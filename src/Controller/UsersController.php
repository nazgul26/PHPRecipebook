<?php
declare(strict_types=1);

namespace App\Controller;

use App\Controller\AppController;
use Authentication\Authenticator\FormAuthenticator;
use Cake\Event\EventInterface;
use Cake\I18n\DateTime;
use Cake\Mailer\MailerAwareTrait;
use Cake\Utility\Security;
use Cake\Utility\Text;
use Cake\Routing\Router;
use Cake\Core\Configure;

class UsersController extends AppController
{
    use MailerAwareTrait;

    public function initialize(): void
    {
        parent::initialize();
    }

    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        $allowPublicAccountCreation = env('ALLOW_PUBLIC_ACCOUNT_CREATION', false) == "true";

        if ($allowPublicAccountCreation) {
            $this->Authentication->allowUnauthenticated([
                'add',
                'reset',
                'resetLink',
                'login',
                'logout'
            ]);
        } else {
            $this->Authentication->allowUnauthenticated([
                'reset',
                'resetLink',
                'login',
                'logout'
            ]);
        }
    }

    public function index()
    {
        $users = $this->paginate($this->Users);

        $this->set(compact('users'));
    }

    protected function isAuthorized($user): bool
    {
        switch ($this->request->getParam('action')) {
            case 'login':
            case 'logout':
            case 'reset':
            case 'resetLink':
                return true;
            case 'edit':
                $id = $this->request->getParam('pass')[0] ?? null;

                return $this->isAdmin || ($id !== null && (int)$id === (int)$user['id']);
            case 'add':
                return $this->isAdmin || env('ALLOW_PUBLIC_ACCOUNT_CREATION', false) == 'true';
            default:
                return $this->isAdmin;
        }
    }

    public function login()
    {
        $result = $this->Authentication->getResult();

        if ($this->request->is('post')) {
            // An existing session also counts as valid, so make sure this form's password was checked
            $provider = $this->Authentication->getAuthenticationService()->getAuthenticationProvider();
            $passwordOk = $result && $result->isValid() && $provider instanceof FormAuthenticator;
            if ($passwordOk) {
                $identity = $this->Authentication->getIdentity();
                // Replaces any earlier login. The plugin alone keeps an existing session as it is.
                $this->Authentication->setIdentity($identity->getOriginalData());

                // Check if account is locked
                $item = $this->Users->get($identity->get('id'));

                if ($item->locked) {
                    $this->Authentication->logout();
                    $this->Flash->error(__('Your account is currently locked. Use the password reset link to reset your password.'));
                    return;
                }

                // Set language preference
                if (!empty($item->language)) {
                    $session = $this->getRequest()->getSession();
                    $session->write('Config.language', $item->language);
                }

                // Update last login time
                $item->last_login = date('Y-m-d H:i:s');
                $this->Users->save($item);

                // Redirect to intended page or recipes index
                $target = $this->Authentication->getLoginRedirect() ?? ['controller' => 'Recipes', 'action' => 'index'];
                return $this->redirect($target);
            }
            if (!$passwordOk) {
                $this->Flash->error(__('Invalid username or password, try again'));
            }
        }
    }

    public function logout()
    {
        $this->Authentication->logout();
        $this->Flash->success(__('Logged out.'));
        return $this->redirect(['controller' => 'Users', 'action' => 'login']);
    }

    public function add()
    {
        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            $data = $this->request->getData();
            if ($data['password1'] === $data['password2']) {
                // only pass on the password to the Entity when there is a value (and it matches the confirm)
                if (!empty($data['password2'])) {
                    $data['password'] = $data['password2']; // hashed by the User entity
                }

                $data['country'] = 'us';

                $user = $this->Users->patchEntity($user, $data, ['associated' => []]);
                $user->access_level = Configure::read('AuthRoles.author');
                if ($this->Users->save($user)) {
                    $this->Flash->success(__('The account created. Login to continue.'));

                    return $this->redirect(['controller' => 'recipes', 'action' => 'index']);
                }
                $this->Flash->error(__('The user could not be saved. Please, try again.'));
            } else {
                $this->Flash->error(__('Passwords did not match. Please, try again.'));
            }
        }

        $this->set(compact('user'));
    }

    public function edit($id = null)
    {
        $user = $this->Users->get(['id' => $id]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            if ($data['password1'] === $data['password2']) {
                // only pass on the password to the Entity when there is a value (and it matches the confirm)
                if (!empty($data['password2'])) {
                    $data['password'] = $data['password2']; // hashed by the User entity
                }

                $user = $this->Users->patchEntity($user, $data, ['associated' => []]);
                $accessLevel = (int)($data['access_level'] ?? 0);
                if ($this->isAdmin && array_key_exists($accessLevel, Configure::read('AuthEditRoles'))) {
                    $user->access_level = $accessLevel;
                }
                if ($this->Users->save($user)) {
                    $this->Flash->success(__('The user has been saved.'));
                    return $this->redirect($this->isAdmin ? ['action' => 'index'] : ['action' => 'edit', $user->id]);
                }
                $this->Flash->error(__('The user could not be saved. Please, try again.'));
            } else {
                $this->Flash->error(__('Passwords did not match. Please, try again.'));
            }
        }
        $this->set(compact('user'));
    }

    public function reset()
    {
        if ($this->request->is('post')) {
            $emailAddress = $this->request->getData('email');
            $item = $this->Users->findByEmail($emailAddress)->first();
            if (isset($item)) {
                $hashedKey = hash('sha256', Text::uuid() . Security::getSalt());
                $item->reset_token = $hashedKey;
                $item->reset_time = date("Y-m-d H:i:s");

                if ($this->Users->save($item)) {
                    $resetLink = Router::url(['controller' => 'users', 'action' => 'resetLink'], true) . '/' . $hashedKey;
                    $this->getMailer('User')->send('resetPassword', [$item->toArray(), $resetLink]);

                    $this->Flash->success(__('Your reset email is on the way!'));
                    return;
                }
                $this->Flash->error(__('Could not send a reset email. Please contact support.'));
            }
            $this->Flash->error(__('Could not find your email address, try again.'));
        }
    }

    public function resetLink($token = null)
    {
        if ($token === null) {
            $this->Flash->error(__('Invalid reset link.'));
            return $this->redirect(['action' => 'login']);
        }

        $item = $this->Users->findByResetToken($token)->first();
        if (!$item) {
            $this->Flash->error(__('Invalid or expired reset link.'));
            return $this->redirect(['action' => 'login']);
        }

        // Check if token has expired (24 hours)
        if ($item->reset_time === null || $item->reset_time < DateTime::now()->subDays(1)) {
            $this->Flash->error(__('This reset link has expired. Please request a new one.'));
            return $this->redirect(['action' => 'reset']);
        }

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            if ($data['password1'] === $data['password2']) {
                if (!empty($data['password2'])) {
                    $item->password = $data['password2']; // hashed by the User entity
                    $item->reset_token = null;
                    $item->reset_time = null;
                    $item->locked = false;

                    if ($this->Users->save($item)) {
                        $this->Flash->success(__('Your password has been reset. Please login.'));
                        return $this->redirect(['action' => 'login']);
                    }
                    $this->Flash->error(__('Could not reset password. Please try again.'));
                }
            } else {
                $this->Flash->error(__('Passwords did not match. Please, try again.'));
            }
        }

        $this->set('user', $item);
    }

    /**
     * Delete method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $user = $this->Users->get(['id' => $id]);
        if ($this->Users->delete($user)) {
            $this->Flash->success(__('The user has been deleted.'));
        } else {
            $this->Flash->error(__('The user could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
