<div class="text-center">
    <h2 style="margin:0;"><?= h($order->agency->name) ?></h2>
    <p><?= h($order->agency->address ?? 'Vente de Pain & Produits') ?><br>
    Tél: <?= h($order->agency->phone ?? '') ?></p>
</div>

<div class="dashed-line"></div>

<div>
    Ticket: <?= h($order->order_number) ?><br>
    Date: <?= $order->created->format('d/m/Y H:i') ?><br>
    Vendeur: <?= h($order->user->username) ?><br>
    Client: <?= $order->hasValue('customer') ? h($order->customer->name) : 'CLIENT COMPTANT' ?>
</div>

<div class="dashed-line"></div>

<table style="width: 100%;">
    <thead>
        <tr>
            <th align="left">Désig.</th>
            <th align="center">Qté</th>
            <th align="right">Total</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($order->order_items as $item): ?>
        <tr>
            <td><?= h($item->product->name) ?></td>
            <td align="center"><?= h($item->quantity) ?></td>
            <td align="right"><?= number_format($item->subtotal, 0, '.', ' ') ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="dashed-line"></div>

<div class="text-right" style="font-size: 14px;">
    TOTAL BRUT: <?= number_format($order->total_amount, 0, '.', ' ') ?> F<br>
    RISTOURNE: - <?= number_format($order->total_discount_value, 0, '.', ' ') ?> F<br>
    <strong style="font-size: 18px;">NET À PAYER: <?= number_format($order->total_amount, 0, '.', ' ') ?> F</strong>
</div>

<div class="dashed-line"></div>

<div class="text-center" style="margin-top: 10px;">
    <strong>Merci de votre fidélité !</strong><br>
    <em>Logiciel de Gestion SANKAP</em>
</div>

<div class="no-print" style="margin-top:20px; text-align:center;">
    <?= $this->Html->link('Retour', ['action' => 'addStaff'], ['class' => 'button']) ?>
</div>