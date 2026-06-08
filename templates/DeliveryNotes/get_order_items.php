<input type="hidden" id="order-customer-name" value="<?= h($order->customer->last_name. ' ' . $order->customer->first_name) ?>">
<input type="hidden" id="order-created-date" value="<?= $order->created->format('Y-m-d\TH:i') ?>">
<?php foreach ($order->order_items as $i => $item): ?>
    <?php 
        $alreadyDelivered = array_sum(array_column($item->delivery_note_items ?? [], 'quantity_delivered'));
        $delivered = $item->quantity_delivered;
        $remainder = $item->quantity - $delivered;
        if ($remainder <= 0) continue;
    ?>
    <tr>
        <td>
            <strong><?= h($item->product->name) ?></strong><br>
            <small><?= h($item->product->sku) ?></small>
            <?= $this->Form->hidden("delivery_note_items.$i.product_id", ['value' => $item->product_id]) ?>
            <?= $this->Form->hidden("delivery_note_items.$i.order_item_id", ['value' => $item->id]) ?>
        </td>
        <td class="text-center"><?= $item->quantity ?></td>
        <td class="text-center"><span class="badge-qty orange"><?= $remainder ?></span></td>
        <td class="text-center">
            <?= $this->Form->number("delivery_note_items.$i.quantity_delivered", [
                'label' => false, 'min' => 0, 'max' => $remainder, 'value' => $remainder, 'class' => 'qty-input'
            ]) ?>
        </td>
    </tr>
<?php endforeach; ?>