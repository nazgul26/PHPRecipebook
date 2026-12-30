<?php
declare(strict_types=1);

namespace App\Controller;

use App\Controller\AppController;
use Cake\Http\Exception\NotFoundException;

class UnitsController extends AppController
{
    // Authentication required for all actions (default behavior in CakePHP 5)

    public function index()
    {
        $query = $this->Units->find()
            ->orderBy(['Units.sort_order' => 'ASC']);
        $units = $this->paginate($query);
        $this->set(compact('units'));
    }

    public function edit($id = null)
    {
        if ($id != null && !$this->Units->exists(['id' => $id])) {
            throw new NotFoundException(__('Invalid unit'));
        }

        if ($id == null) {
            $unit = $this->Units->newEmptyEntity();
        } else {
            $unit = $this->Units->get(['id' => $id]);
        }

        if ($this->request->is(['patch', 'post', 'put'])) {
            $unit = $this->Units->patchEntity($unit, $this->request->getData());
            if ($this->Units->save($unit)) {
                $this->Flash->success(__('The unit has been saved.'),
                ['params' => ['event' => 'saved.unit']]);

                return $this->redirect(['action' => 'edit']);
            }
            $this->Flash->error(__('The unit could not be saved. Please, try again.'));
        }
        $this->set(compact('unit'));
    }

    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $unit = $this->Units->get(['id' => $id]);
        if ($this->Units->delete($unit)) {
            $this->Flash->success(__('The unit has been deleted.'));
        } else {
            $this->Flash->error(__('The unit could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
