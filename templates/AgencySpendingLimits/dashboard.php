<div class="limit-module">
    <!-- Header contextuel -->
    <header class="module-header">
        <div class="header-container">
            <h2>Gestion du Budget Agence</h2>
            <p class="subtitle">Contrôle des plafonds de décaissement en temps réel</p>
        </div>
    </header>

    <main class="module-body">
        <!-- 1. JAUGE DE CONSOMMATION GLOBAL -->
        <section class="card main-gauge-card">
            <div class="card-body">
                <span class="card-title">Consommation de l'enveloppe active</span>
                
                <div class="gauge-metrics">
                    <span class="consumed-value"><?= number_format($totalConsumed, 0, '.', ' ') ?> <small>FCFA</small></span>
                    <span class="separator">/</span>
                    <span class="limit-value"><?= number_format($limitAmount, 0, '.', ' ') ?> FCFA</span>
                </div>

                <!-- Barre de progression réactive -->
                <div class="progress-wrapper">
                    <div class="progress-bar">
                        <div class="progress-fill <?= $percentage >= 90 ? 'danger' : ($percentage >= 75 ? 'warning' : 'success') ?>" 
                             style="width: <?= min($percentage, 100) ?>%"></div>
                    </div>
                    <div class="progress-meta">
                        <span>Utilisé : <?= round($percentage, 1) ?>%</span>
                        <span>Reste : <strong><?= number_format($remaining, 0, '.', ' ') ?> FCFA</strong></span>
                    </div>
                </div>

                <?php if ($limitStatus): ?>
                    <div class="period-badge">
                        <i class="fa-solid fa-calendar-days"></i> 
                        Période : du <?= h($limitStatus->effective_from->format('d/m/Y')) ?> 
                        au <?= $limitStatus->effective_to ? h($limitStatus->effective_to->format('d/m/Y')) : 'Indéterminé' ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- 2. COMPTEURS ET ALERTES METIERS -->
        <section class="metrics-grid">
            <div class="card mini-card">
                <div class="card-body">
                    <span class="mini-label">Tentatives de dépassement</span>
                    <div class="mini-value text-danger">
                        <i class="fa-solid fa-triangle-exclamation"></i> 
                        <?= $limitStatus ? $limitStatus->times_reached_count : 0 ?>
                    </div>
                    <span class="mini-desc">Blocages systèmes générés</span>
                </div>
            </div>

            <div class="card mini-card">
                <div class="card-body">
                    <span class="mini-label">Ajustements budgétaires</span>
                    <div class="mini-value text-info">
                        <i class="fa-solid fa-pen-to-square"></i> 
                        <?= $limitStatus ? $limitStatus->modified_count : 0 ?>
                    </div>
                    <span class="mini-desc">Révisions de l'enveloppe actuelle</span>
                </div>
            </div>
        </section>

        <!-- 3. TABLEAU DES HISTORIQUES (Optimisation Mobile via Cards, Desktop via Table) -->
        <section class="card history-card">
            <div class="card-body">
                <span class="card-title">Historique des allocations budgétaires</span>
                
                <div class="responsive-table-container">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th>Montant Limite</th>
                                <th>Début de validité</th>
                                <th>Fin de validité</th>
                                <th>Modifications</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($history as $item): ?>
                                <tr>
                                    <td class="bold-amount"><?= number_format($item->limit_amount, 0, '.', ' ') ?> <small>XAF</small></td>
                                    <td><span class="date-badge"><?= h($item->effective_from->format('d/m/Y')) ?></span></td>
                                    <td><span class="date-badge"><?= $item->effective_to ? h($item->effective_to->format('d/m/Y')) : 'En cours' ?></span></td>
                                    <td><span class="count-badge"><?= $item->modified_count ?> révision(s)</span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>
</div>

<style>
/* --- FONDATIONS CSS - MOBILE FIRST --- */
.limit-module {
    padding: 12px;
    font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    background-color: #f8f9fa;
    min-height: 100vh;
}

.module-header { margin-bottom: 20px; }
.module-header h2 { font-size: 1.4rem; color: #1e293b; margin: 0; font-weight: 700; }
.module-header .subtitle { font-size: 0.85rem; color: #64748b; margin: 4px 0 0 0; }

.module-body {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

/* --- CARTES --- */
.card {
    background: #ffffff;
    border-radius: 14px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 1px 3px rgba(0,0,0,0.02);
}
.card-body { padding: 16px; }
.card-title { display: block; font-size: 0.9rem; font-weight: 600; color: #475569; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.5px; }

/* --- COMPOSANTS DE JAUGE --- */
.gauge-metrics { display: flex; align-items: baseline; gap: 8px; margin-bottom: 16px; }
.consumed-value { font-size: 1.8rem; font-weight: 800; color: #0f172a; }
.consumed-value small { font-size: 0.9rem; color: #64748b; }
.separator { color: #cbd5e1; font-size: 1.2rem; }
.limit-value { font-size: 1.1rem; color: #64748b; font-weight: 500; }

.progress-bar { height: 10px; background: #f1f5f9; border-radius: 6px; overflow: hidden; }
.progress-fill { height: 100%; border-radius: 6px; transition: width 0.5s cubic-bezier(0.4, 0, 0.2, 1); }
.progress-fill.success { background: #10b981; }
.progress-fill.warning { background: #f59e0b; }
.progress-fill.danger { background: #ef4444; }

.progress-meta { display: flex; justify-content: space-between; font-size: 0.8rem; color: #64748b; margin-top: 8px; }
.period-badge { display: inline-flex; align-items: center; gap: 6px; background: #f1f5f9; padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; color: #475569; margin-top: 16px; font-weight: 500; }

/* --- GRILLE DE KPIS --- */
.metrics-grid { display: grid; grid-template-columns: 1fr; gap: 12px; }
.mini-card { text-align: center; }
.mini-label { font-size: 0.8rem; font-weight: 500; color: #64748b; }
.mini-value { font-size: 1.6rem; font-weight: 700; margin: 6px 0; display: flex; align-items: center; justify-content: center; gap: 8px; }
.mini-desc { font-size: 0.75rem; color: #94a3b8; }
.text-danger { color: #ef4444; }
.text-info { color: #06b6d4; }

/* --- COMPORTEMENT TABLEAU (MOBILE SCROLL) --- */
.responsive-table-container { overflow-x: auto; -webkit-overflow-scrolling: touch; margin-top: 8px; }
.modern-table { width: 100%; border-collapse: collapse; text-align: left; font-size: 0.85rem; }
.modern-table th { background: #f8f9fa; padding: 10px; color: #64748b; font-weight: 600; border-bottom: 2px solid #edf2f7; white-space: nowrap; }
.modern-table td { padding: 12px 10px; border-bottom: 1px solid #f1f5f9; white-space: nowrap; }
.bold-amount { font-weight: 700; color: #1e293b; }
.date-badge { background: #f8f9fa; padding: 2px 6px; border-radius: 4px; border: 1px solid #e2e8f0; }
.count-badge { color: #475569; font-weight: 500; }

/* --- MEDIA QUERIES OPTIMISATIONS DESKTOP (Ecrans > 768px) --- */
@media (min-width: 768px) {
    .limit-module { padding: 24px; max-width: 1200px; margin: 0 auto; }
    .module-header h2 { font-size: 1.8rem; }
    
    /* Grid à double niveau sur PC */
    .module-body {
        display: grid;
        grid-template-columns: 2fr 1fr; /* Jauge à gauche, compteurs à droite */
        gap: 20px;
    }
    
    .main-gauge-card { grid-column: 1; }
    .metrics-grid { grid-column: 2; grid-template-columns: 1fr; height: 100%; gap: 16px; }
    .history-card { grid-column: 1 / span 2; } /* Historique prend toute la largeur en bas */
    
    .card-body { padding: 24px; }
    .consumed-value { font-size: 2.4rem; }
    .modern-table th, .modern-table td { padding: 14px 16px; font-size: 0.9rem; }
}
</style>