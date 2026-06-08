<?php
/**
 * @var \Cake\ORM\ResultSet $debtors
 * @var array $agencies
 * @var bool $isMultiAgencyUser
 * @var string $search
 * @var string $selectedAgencyId
 */
?>

<!-- STYLE HYBRIDE MOBILE-FIRST & DESKTOP OPTIMISÉ -->
<style>
    /* Conteneur global : s'adapte à la taille de l'écran */
    .responsive-debtors-container { 
        width: 100%; 
        margin: 0 auto; 
        background: #f7fafc; 
        min-height: 100vh; 
        padding-bottom: 5rem; 
        font-family: system-ui, -apple-system, sans-serif; 
    }
    
    /* En-tête collant (Sticky) */
    .sticky-header { 
        position: sticky; 
        top: 0; 
        background: #ffffff; 
        z-index: 100; 
        padding: 1rem; 
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); 
        border-bottom: 1px solid #e2e8f0; 
    }
    
    /* Barre de recherche adaptative */
    .search-flex-container {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        margin-top: 0.75rem;
    }
    .search-box { display: flex; gap: 0.5rem; flex: 1; }
    .search-input { flex: 1; height: 2.8rem; border-radius: 0.5rem; border: 1px solid #cbd5e0; padding: 0 0.8rem; font-size: 0.95rem; }
    .filter-select { width: 100%; height: 2.8rem; border-radius: 0.5rem; border: 1px solid #cbd5e0; background-color: #fff; font-size: 0.9rem; padding: 0 0.5rem; }
    
    /* Grille de cartes : 1 colonne sur mobile, 2 sur tablette, 3 sur grand écran */
    .debtors-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1rem;
        padding: 1rem;
    }
    
    /* Carte client */
    .debtor-card { 
        background: #ffffff; 
        border-radius: 0.75rem; 
        padding: 1.25rem; 
        border: 1px solid #e2e8f0; 
        box-shadow: 0 1px 3px rgba(0,0,0,0.02); 
        display: flex; 
        flex-direction: column; 
        justify-content: space-between;
        gap: 0.75rem; 
    }
    
    .badge-agency { background: #edf2f7; color: #4a5568; font-size: 0.75rem; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-weight: 600; width: fit-content; }
    .debt-amount { color: #e53e3e; font-size: 1.4rem; font-weight: 800; text-align: right; }
    
    /* Bouton tactile universel */
    .btn-action-touch { background: #3182ce; color: white; border: none; border-radius: 0.5rem; height: 3rem; width: 100%; font-weight: 700; display: flex; align-items: center; justify-content: center; gap: 0.5rem; text-decoration: none; font-size: 0.95rem; }
    .btn-action-touch:active { background: #2b6cb0; transform: scale(0.98); }

    /* --- MEDIA QUERIES : PASSAGE AU MODE DESKTOP --- */
    @media (min-width: 768px) {
        .debtors-grid { grid-template-columns: repeat(2, 1fr); }
        .search-flex-container { flex-direction: row; align-items: center; }
        .filter-select { width: 250px; }
    }
    @media (min-width: 1200px) {
        .debtors-grid { grid-template-columns: repeat(3, 1fr); }
    }
</style>

<div class="row">
    <!-- Barre latérale CakePHP préservée (se cache ou se réduit généralement sur mobile) -->
    <?= $this->element('Finance/sidebar') ?>
    
    <!-- Zone de contenu élargie à 100% sur mobile et 80% sur desktop -->
    <div class="column column-80">
        <div class="responsive-debtors-container">
            
            <!-- EN-TÊTE ET FILTRES DE RECHERCHE -->
            <div class="sticky-header">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h1 style="margin: 0; font-size: 1.25rem; font-weight: 800; color: #1a202c;">
                        <i class="fa-solid fa-users-rectangle" style="color: #e53e3e;"></i> Clients Débiteurs
                    </h1>
                    <span style="background: #fff5f5; color: #c53030; font-size: 0.85rem; font-weight: 700; padding: 0.2rem 0.6rem; border-radius: 1rem;">
                        <?= $debtors->count() ?> en attente
                    </span>
                </div>

                <?= $this->Form->create(null, ['type' => 'get', 'valueSources' => 'query']) ?>
                    <div class="search-flex-container">
                        <div class="search-box">
                            <input type="text" name="search" value="<?= h($search) ?>" placeholder="🔍 Rechercher nom, prénom, tel..." class="search-input">
                            <button type="submit" style="background: #4a5568; color: white; border: none; padding: 0 1rem; border-radius: 0.5rem; font-weight: bold; cursor: pointer;">OK</button>
                        </div>

                        <!-- Filtre agence aligné proprement sur desktop, en dessous sur mobile -->
                        <?php if ($isMultiAgencyUser): ?>
                            <div class="filter-box">
                                <?= $this->Form->control('agency_id', [
                                    'options' => $agencies,
                                    'empty' => '🏢 Toutes les agences',
                                    'label' => false,
                                    'class' => 'filter-select',
                                    'value' => $selectedAgencyId,
                                    'onchange' => 'this.form.submit()'
                                ]) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?= $this->Form->end() ?>
            </div>

            <!-- CORPS / GRILLE DE CARTES TACTILES ET ADAPTATIVES -->
            <div>
                <?php if ($debtors->isEmpty()): ?>
                    <div style="text-align: center; padding: 4rem 1rem; color: #a0aec0;">
                        <i class="fa-solid fa-circle-check" style="font-size: 3.5rem; color: #48bb78; margin-bottom: 1rem;"></i>
                        <p style="font-weight: 600; margin: 0; font-size: 1.1rem;">Aucun client débiteur trouvé</p>
                        <small>Toutes les livraisons de cette sélection sont soldées.</small>
                    </div>
                <?php else: ?>
                    <div class="debtors-grid">
                        <?php foreach ($debtors as $relation): ?>
                            <div class="debtor-card">
                                
                                <!-- Partie supérieure : Infos clients -->
                                <div>
                                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 0.5rem;">
                                        <div>
                                            <span class="badge-agency">
                                                <i class="fa-solid fa-building"></i> <?= h($relation->agency->name) ?>
                                            </span>
                                            <h2 style="margin: 0.5rem 0 0.25rem 0; font-size: 1.1rem; font-weight: 700; color: #2d3748; line-height: 1.3;">
                                                <?= h($relation->customer->last_name . ' ' . $relation->customer->first_name) ?>
                                            </h2>
                                            <a href="tel:<?= h($relation->customer->phone) ?>" style="color: #4a5568; text-decoration: none; font-size: 0.9rem; display: inline-flex; align-items: center; gap: 0.3rem;">
                                                <i class="fa-solid fa-phone" style="color: #48bb78;"></i> <?= h($relation->customer->phone) ?>
                                            </a>
                                        </div>
                                        
                                        <!-- Affichage financier à droite -->
                                        <div style="flex-shrink: 0;">
                                            <small style="font-size: 0.7rem; color: #a0aec0; text-transform: uppercase; display: block; text-align: right; font-weight: 600;">Dette due</small>
                                            <div class="debt-amount"><?= number_format((float)$relation->amount_due, 0, ',', ' ') ?> F</div>
                                            
                                            <?php if ((float)$relation->credit_balance > 0): ?>
                                                <small style="display:block; text-align:right; color:#2f855a; font-weight: 700; font-size: 0.8rem; background: #f0fff4; padding: 0.1rem 0.3rem; border-radius: 0.25rem; margin-top: 0.2rem;">
                                                    Avoir: <?= number_format((float)$relation->credit_balance, 0, ',', ' ') ?> F
                                                </small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Partie basse : Séparateur et Action bouton -->
                                <div>
                                    <button class="btn-action-touch" onclick="openPaymentModal({
                                        customerId: '<?= $relation->customer->id ?>',
                                        amountDue: '<?= $relation->amount_due ?>',
                                        creditBalance: '<?= $relation->credit_balance ?>'
                                    })">
                                        <i class="fa-solid fa-money-bill-wave"></i> Encaisser le client
                                    </button>
                                </div>
                                
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            
        </div>
    </div>
</div>