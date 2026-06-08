<div class="row">
    <?= $this->element('Deliveries/sidebar') ?>
    
    <div class="column column-80 main-content">
        <div class="pointer-container">
    
            <header class="pointer-header">
                <h2 class="header-title"><i class="fas fa-truck-loading"></i> ESPACE POINTEUR</h2>
                <div class="search-wrapper">
                    <div class="search-input-container">
                        <i class="fas fa-search search-icon" id="search-status-icon"></i>
                        <input type="text" id="quick-scan" placeholder="Saisissez ou scannez un N° de commande, un nom ou prénom de client..." autofocus>
                    </div>
                </div>

                <?= $this->Form->postLink(
                            __('<i class="fas fa-sync"></i> Actualiser'), 
                            ['action' => 'fixPartialDeliveries'], 
                            [
                                'escape' => false, 
                                'class' => 'btn-outline',
                                'confirm' => __("Attention,  Souhaitez-vous continuer ?")
                            ]
                        ) ?>
            </header>

            <div class="stats-grid">
                <div class="stat-card blue">
                    <small>Bons de Livraison (Aujourd'hui)</small>
                    <h1><?= $stats['bl_count'] ?></h1>
                </div>
                <div class="stat-card green">
                    <small>Unités Sorties (Total)</small>
                    <h1><?= number_format($stats['items_delivered']) ?></h1>
                </div>
                <div class="stat-card orange">
                    <small>Commandes en Attente</small>
                    <h1><?= $stats['pending_orders'] ?></h1>
                </div>
            </div>

            <div class="data-section">
                <h3 class="section-title">
                    <i class="fas fa-list"></i> File d'attente des chargements
                </h3>
                
                <div class="table-responsive">
                    <table class="mobile-to-cards">
                        <thead>
                            <tr>
                                <th>Priorité</th>
                                <th>N° Commande</th>
                                <th>Client</th>
                                <th>Progression</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pendingOrders as $order): ?>
                                <?php 
                                    $totalOrdered = 0;
                                    $totalDelivered = 0;
                                    $totalItems = 0;
                                    foreach($order->order_items as $it) {
                                        $totalOrdered += $it->quantity;
                                        $totalItems ++;
                                        foreach($it->delivery_note_items as $dn) $totalDelivered += $dn->quantity_delivered;
                                    }
                                    $percent = ($totalOrdered > 0) ? ($totalDelivered / $totalOrdered) * 100 : 0;
                                    
                                    // Concaténation complète (Prénom + Nom) pour le filtrage
                                    $customerFullName = trim(($order->customer->first_name ?? '') . ' ' . ($order->customer->last_name ?? ''));
                                ?>
                                <tr class="order-row" 
                                    data-search-number="<?= h(strtolower($order->order_number)) ?>" 
                                    data-search-customer="<?= h(strtolower($customerFullName)) ?>">
                                    
                                    <td data-label="Priorité">
                                        <span class="badge-time">
                                            <i class="far fa-clock"></i> <?= $order->created->timeAgoInWords() ?>
                                        </span>
                                    </td>
                                    <td data-label="N° Commande" class="order-number"><?= h($order->order_number) ?></td>
                                    <td data-label="Client" class="customer-name"><?= h($customerFullName) ?></td>
                                    <td data-label="Progression">
                                        <div class="progress-container">
                                            <div class="progress-bar" style="width: <?= $percent/$totalItems ?>%;"></div>
                                        </div>
                                        <small class="progress-text"><?= round($percent/$totalItems) ?>% (<?= $totalDelivered ?> / <?= $totalOrdered ?>)</small>
                                    </td>
                                    <td class="text-right actions-cell">
                                        <div class="btn-group">
                                            <?= $this->Html->link('<i class="fas fa-eye"></i>', ['action' => 'view', $order->uuid], ['escape' => false, 'class' => 'btn-icon']) ?>
                                            <?php if ($totalDelivered >= 1): ?>
                                                <?= $this->Html->link('<i class="fas fa-user-edit"></i>', ['controller' => 'DeliveryNotes','action' => 'editQuantities', $order->uuid], ['escape' => false, 'class' => 'btn-icon']) ?>

                                                <?= $this->Form->postLink(
                                                        '<i class="fas fa-clipboard-check"></i>',
                                                        ['action' => 'changeStatus', $order->uuid, 'delivered'],
                                                        ['escape' => false, 'class' => 'btn-icon', 'confirm' => __('Terminer la livraison ?')]
                                                    ) ?>
                                            <?php endif ?>
                                            
                                            <?php if ($totalDelivered === $totalOrdered): ?>
                                                <?= $this->Html->link('<i class="fas fa-file-export"></i>', ['controller' => 'DeliveryNotes', 'action' => 'viewByOrder', $order->uuid], ['escape' => false, 'class' => 'btn-icon']) ?>
                                            <?php endif ?>
                                            
                                            <?= $this->Html->link('<i class="fas fa-truck"></i> Charger', ['controller' => 'DeliveryNotes', 'action' => 'add', $order->uuid], ['escape' => false, 'class' => 'btn-deliver']) ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            
                            <tr id="no-results-row" style="display: none;">
                                <td colspan="5" style="text-align: center; padding: 30px; color: #7f8c8d; font-style: italic;">
                                    <i class="fas fa-search-minus" style="font-size: 1.5rem; display: block; margin-bottom: 10px;"></i>
                                    Aucune commande ne correspond à ce numéro ou à ce client.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* --- BASE & LAYOUT --- */
.pointer-container { padding: 15px; background: #f0f2f5; min-height: 100vh; font-family: sans-serif; }

/* --- HEADER & ZONE DE RECHERCHE FORTE MISE EN ÉVIDENCE --- */
.pointer-header { 
    background: #1e293b; padding: 25px 20px; border-radius: 12px; margin-bottom: 20px;
    display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 20px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}
.header-title { color: #fff; margin: 0; font-size: 1.4rem; font-weight: 700; }
.search-wrapper { flex: 1; min-width: 320px; max-width: 650px; }

.search-input-container {
    position: relative;
    width: 100%;
}
.search-icon {
    position: absolute;
    left: 18px;
    top: 50%;
    transform: translateY(-50%);
    color: #3b82f6;
    font-size: 1.2rem;
    transition: all 0.3s ease;
}
/* Style d'animation lors de la saisie (icône clignotante/tournante optionnelle) */
.search-icon.is-typing {
    color: #e67e22;
    animation: pulse 1s infinite alternate;
}
#quick-scan { 
    width: 100%; 
    padding: 16px 20px 16px 50px; 
    border-radius: 8px; 
    border: 2px solid transparent; 
    font-size: 1.1rem;
    background-color: #ffffff;
    color: #1e293b;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    box-sizing: border-box;
}
#quick-scan:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.25), 0 4px 20px rgba(0, 0, 0, 0.15);
}

/* --- STATS GRID --- */
.stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px; margin-bottom: 25px; }
.stat-card { background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-left: 6px solid #ccc; }
.stat-card.blue { border-left-color: #3498db; }
.stat-card.green { border-left-color: #27ae60; }
.stat-card.orange { border-left-color: #e67e22; }
.stat-card h1 { margin: 10px 0 0; font-size: 1.8rem; color: #2c3e50; }

/* --- TABLE & CARDS RESPONSIVE --- */
.data-section { background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
.section-title { color: #2c3e50; border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 15px; }

@media (max-width: 768px) {
    .mobile-to-cards thead { display: none; }
    .mobile-to-cards tr { 
        display: block; border: 1px solid #eee; border-radius: 10px; 
        margin-bottom: 15px; padding: 10px; background: #fafafa;
    }
    .mobile-to-cards td { 
        display: flex; justify-content: space-between; align-items: center;
        padding: 8px 5px; border: none; text-align: right;
    }
    .mobile-to-cards td::before { 
        content: attr(data-label); font-weight: bold; color: #7f8c8d; font-size: 0.85rem; text-align: left;
    }
    .actions-cell { display: block !important; text-align: center !important; margin-top: 10px; border-top: 1px solid #eee !important; padding-top: 15px !important; }
    .btn-group { display: flex; gap: 10px; width: 100%; }
    .btn-deliver { flex-grow: 1; text-align: center; justify-content: center; }
}

/* --- UI ELEMENTS --- */
.badge-time { background: #ebf5fb; color: #2980b9; padding: 5px 10px; border-radius: 6px; font-size: 0.8rem; }
.order-number { font-weight: bold; color: #2c3e50; }
.progress-container { width: 100%; background: #eee; height: 8px; border-radius: 4px; margin-top: 5px; overflow: hidden; }
.progress-bar { background: #27ae60; height: 100%; transition: width 0.5s ease; }
.progress-text { font-size: 0.75rem; color: #666; }

.btn-deliver { background: #27ae60; color: white !important; padding: 10px 18px; border-radius: 6px; text-decoration: none; font-weight: bold; display: flex; align-items: center; gap: 8px; }
.btn-icon { background: #f8f9fa; color: #555; padding: 10px 12px; border-radius: 6px; border: 1px solid #ddd; text-decoration: none; }
.text-right { text-align: right; }
.btn-group { display: flex; gap: 5px; justify-content: flex-end; }

@keyframes pulse { from { opacity: 1; } to { opacity: 0.4; } }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const scanInput = document.getElementById('quick-scan');
    const noResultsRow = document.getElementById('no-results-row');
    const statusIcon = document.getElementById('search-status-icon');
    
    let searchTimeout; // Gère le debounce fluide (500ms d'inactivité)
    let maxWaitTimeout; // Sécurité matérielle forcée à 3000ms max
    let isTyping = false;

    scanInput.focus();

    // Fonction maîtresse qui exécute le filtrage
    function executeSearch() {
        // Nettoyage des processus d'attente
        clearTimeout(searchTimeout);
        clearTimeout(maxWaitTimeout);
        
        isTyping = false;
        statusIcon.classList.remove('is-typing');
        statusIcon.style.color = '#3b82f6'; // Retour au bleu initial

        const searchTerm = scanInput.value.trim().toLowerCase();
        let visibleRowsCount = 0;
        const rows = document.querySelectorAll('.order-row');

        rows.forEach(row => {
            const orderNumber = row.getAttribute('data-search-number') || '';
            const customerName = row.getAttribute('data-search-customer') || '';

            // Double filtrage : N° Commande OU Nom du client
            if (orderNumber.includes(searchTerm) || customerName.includes(searchTerm)) {
                row.style.display = '';
                visibleRowsCount++;
            } else {
                row.style.display = 'none';
            }
        });

        // Affichage du message si aucun élément trouvé
        if (visibleRowsCount === 0 && searchTerm !== '') {
            noResultsRow.style.display = '';
        } else {
            noResultsRow.style.display = 'none';
        }
    }

    // Écouteur sur la saisie du clavier
    scanInput.addEventListener('input', function() {
        // Si l'utilisateur commence à écrire
        if (!isTyping) {
            isTyping = true;
            statusIcon.classList.add('is-typing'); // L'icône passe à l'orange pour indiquer l'attente
            
            // SÉCURITÉ MAXIMUM : Si l'utilisateur écrit en continu sans s'arrêter, 
            // on déclenche obligatoirement la recherche au bout de 3 secondes (3000ms)
            maxWaitTimeout = setTimeout(function() {
                executeSearch();
            }, 3000);
        }

        // DEBOUNCE STANDARD : On réinitialise l'attente courte à chaque nouvelle lettre.
        // La recherche partira automatiquement 500ms après la dernière touche pressée.
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            executeSearch();
        }, 500);
    });
});
</script>