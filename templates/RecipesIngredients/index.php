<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\RecipesIngredient> $recipesIngredients
 */
?>
<div class="recipesIngredients index content">
    <?= $this->Html->link(__('New Recipes Ingredient'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Recipes Ingredients') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('uuid') ?></th>
                    <th><?= $this->Paginator->sort('recipe_id') ?></th>
                    <th><?= $this->Paginator->sort('ingredient_id') ?></th>
                    <th><?= $this->Paginator->sort('standard_quantity') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recipesIngredients as $recipesIngredient): ?>
                <tr>
                    <td><?= $this->Number->format($recipesIngredient->id) ?></td>
                    <td><?= h($recipesIngredient->uuid) ?></td>
                    <td><?= $recipesIngredient->hasValue('recipe') ? $this->Html->link($recipesIngredient->recipe->name, ['controller' => 'Recipes', 'action' => 'view', $recipesIngredient->recipe->id]) : '' ?></td>
                    <td><?= $recipesIngredient->hasValue('ingredient') ? $this->Html->link($recipesIngredient->ingredient->name, ['controller' => 'Ingredients', 'action' => 'view', $recipesIngredient->ingredient->id]) : '' ?></td>
                    <td><?= $recipesIngredient->standard_quantity === null ? '' : $this->Number->format($recipesIngredient->standard_quantity) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $recipesIngredient->recipe_id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $recipesIngredient->recipe_id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $recipesIngredient->recipe_id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $recipesIngredient->recipe_id),
                            ]
                        ) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>