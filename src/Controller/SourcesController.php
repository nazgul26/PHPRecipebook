<?php
declare(strict_types=1);

namespace App\Controller;

use App\Controller\AppController;
use Cake\Http\Exception\NotFoundException;

class SourcesController extends AppController
{
    // Authentication required for all actions (default behavior in CakePHP 5)

    protected function isAuthorized($user): bool
    {
        $id = $this->request->getParam('pass')[0] ?? null;
        if ($id !== null && in_array($this->request->getParam('action'), ['edit', 'delete'], true)) {
            return $this->ownsOrEdits($id, $user);
        }

        return parent::isAuthorized($user);
    }

    public function index()
    {
        $query = $this->Sources->find()
            ->contain(['Users']);
        $sources = $this->paginate($query);
        $this->set(compact('sources'));
    }

    public function edit($id = null)
    {
        if ($id != null && !$this->Sources->exists(['id' => $id])) {
            throw new NotFoundException(__('Invalid source'));
        }

        if ($id == null) {
            $source = $this->Sources->newEmptyEntity();
        } else {
            $source = $this->Sources->get(['id' => $id]);
        }

        if ($this->request->is(['patch', 'post', 'put'])) {
            $source = $this->Sources->patchEntity($source, $this->request->getData(), ['associated' => []]);
            if ($source->isNew()) {
                $source->user_id = $this->Authentication->getIdentity()?->get('id');
            }
            if ($this->Sources->save($source)) {
                $this->Flash->success(__('The source has been saved.'),
                ['params' => ['event' => 'saved.source']]);

                return $this->redirect(['action' => 'edit']);
            }
            $this->Flash->error(__('The price range could not be saved. Please, try again.'));
        }
        $this->set(compact('source'));
    }


    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $source = $this->Sources->get(['id' => $id]);
        if ($this->Sources->delete($source)) {
            $this->Flash->success(__('The source has been deleted.'));
        } else {
            $this->Flash->error(__('The source could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
