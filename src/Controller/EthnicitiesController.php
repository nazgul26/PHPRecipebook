<?php
declare(strict_types=1);

namespace App\Controller;

use App\Controller\AppController;
use Cake\Http\Exception\NotFoundException;

class EthnicitiesController extends AppController
{
    // Authentication required for all actions (default behavior in CakePHP 5)

    public function index(): void
    {
        $ethnicities = $this->paginate($this->Ethnicities);
        $this->set(compact('ethnicities'));
    }

    public function edit($id = null)
    {
        if ($id != null && !$this->Ethnicities->exists(['id' => $id])) {
            throw new NotFoundException(__('Invalid ethnicity'));
        }

        if ($id == null) {
            $ethnicity = $this->Ethnicities->newEmptyEntity();
        } else {
            $ethnicity = $this->Ethnicities->get(['id' => $id]);
        }

        if ($this->request->is(['patch', 'post', 'put'])) {
            $ethnicity = $this->Ethnicities->patchEntity($ethnicity, $this->request->getData());
            if ($this->Ethnicities->save($ethnicity)) {
                $this->Flash->success(__('The ethnicity has been saved.'),
                    ['params' => ['event' => 'saved.ethnicity']]);

                return $this->redirect(array('action' => 'edit'));
            }
            $this->Flash->error(__('The ethnicity could not be saved. Please, try again.'));
        }

        $this->set(compact('ethnicity'));
    }

    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $ethnicity = $this->Ethnicities->get(['id' => $id]);
        if ($this->Ethnicities->delete($ethnicity)) {
            $this->Flash->success(__('The ethnicity has been deleted.'));
        } else {
            $this->Flash->error(__('The ethnicity could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
