<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\ProductionSession> $activeSessions
 * @var array $stats
 */
?>
<div class="row">
    <?= $this->element('Production/sidebar') ?>

    <div class="column column-80">
        <div class="production-sessions index content">
            
            <div class="header-prod" style="background: linear-gradient(135deg, #e67e22, #d35400); color: white; padding: 25px; border-radius: 12px; margin-bottom: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                <div class="row">
                    <div class="column">
                        <h2 style="color: white; margin:0;"><i class="fas fa-industry"></i> <?= __('Atelier de Production') ?></h2>
                        <p style="opacity: 0.9; margin-top:5px;"><?= __('Suivi des shifts et rendement des matières premières') ?></p>
                    </div>
                    <div class="column text-right">
                        <?= $this->Html->link(__('<i class="fas fa-plus-circle"></i> Démarrer une Session'), ['action' => 'start'], ['escape' => false, 'class' => 'button', 'style' => 'background:white; color:#e67e22; border:none; font-weight:bold;']) ?>
                    </div>
                </div>
            </div>

            <div class="row" style="margin-bottom: 25px;">
                <div class="column">
                    <div class="stat-card" style="background: white; padding: 20px; border-radius: 8px; border-left: 5px solid #e67e22; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
                        <small class="text-muted" style="text-transform: uppercase; font-weight: bold;"><?= __('Sessions Actives') ?></small>
                        <h3 style="margin: 5px 0 0 0; color: #2c3e50;"><?= count($activeSessions->toArray()) ?></h3>
                    </div>
                </div>
                <div class="column">
                    <div class="stat-card" style="background: white; padding: 20px; border-radius: 8px; border-left: 5px solid #27ae60; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
                        <small class="text-muted" style="text-transform: uppercase; font-weight: bold;"><?= __('Farine Totale (Shift)') ?></small>
                        <h3 style="margin: 5px 0 0 0; color: #2c3e50;"><?= number_format($stats['total_flour'] ?? 0, 2) ?> <small>kg</small></h3>
                    </div>
                </div>
                <div class="column">
                    <div class="stat-card" style="background: white; padding: 20px; border-radius: 8px; border-left: 5px solid #3498db; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
                        <small class="text-muted" style="text-transform: uppercase; font-weight: bold;"><?= __('Rendement Moyen') ?></small>
                        <h3 style="margin: 5px 0 0 0; color: #2c3e50;"><?= number_format($stats['avg_yield'] ?? 0, 2) ?> <small>pts</small></h3>
                    </div>
                </div>
            </div>

            <div class="card" style="background: white; border-radius: 8px; border: 1px solid #eee; overflow: hidden;">
                <div class="table-responsive">
                    <table class="table-custom" style="width: 100%; border-collapse: collapse;">
                        <thead style="background: #f8f9fa;">
                            <tr>
                                <th style="padding: 15px; border-bottom: 2px solid #eee;"><?= __('Shift / Début') ?></th>
                                <th style="padding: 15px; border-bottom: 2px solid #eee;"><?= __('Farine (kg)') ?></th>
                                <th style="padding: 15px; border-bottom: 2px solid #eee;"><?= __('Poids Total (kg)') ?></th>
                                <th style="padding: 15px; border-bottom: 2px solid #eee;"><?= __('Rendement') ?></th>
                                <th style="padding: 15px; border-bottom: 2px solid #eee;"><?= __('Statut') ?></th>
                                <th style="padding: 15px; border-bottom: 2px solid #eee;" class="actions"><?= __('Actions') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($activeSessions->isEmpty()): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 50px; color: #95a5a6;">
                                        <i class="fas fa-bread-slice fa-3x" style="margin-bottom: 15px; opacity: 0.3;"></i><br>
                                        <?= __('Aucune session de production active.') ?>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($activeSessions as $session): ?>
                                    <tr style="border-bottom: 1px solid #eee;">
                                        <td style="padding: 15px;">
                                            <strong style="color: #d35400;"><?= h($session->production_shift->name) ?></strong><br>
                                            <small class="text-muted">Démarré le <?= $session->start_time->format('d/m H:i') ?></small>
                                        </td>
                                        <td style="padding: 15px; font-weight: bold;"><?= number_format($session->total_flour_used, 1) ?> kg</td>
                                        <td style="padding: 15px;"><?= number_format($session->total_session_weight / 1000, 2) ?> kg</td>
                                        <td style="padding: 15px;">
                                            <span style="color: #27ae60; font-weight: bold;">
                                                <?= number_format($session->total_session_yield, 2) ?>
                                            </span>
                                            <br><small class="text-muted"><?= number_format($session->avg_weight_per_bag, 1) ?> kg/sac</small>
                                        </td>
                                        <td style="padding: 15px;">
                                            <?php 
                                                $styles = [
                                                    'open' => 'background: #e1f5fe; color: #0288d1;',
                                                    'completed' => 'background: #e8f5e9; color: #2e7d32;',
                                                    'close' => 'background: #fafafa; color: #616161;'
                                                ];
                                            ?>
                                            <span class="badge" style="padding: 5px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; <?= $styles[$session->status] ?? '' ?>">
                                                <?= h(strtoupper($session->status)) ?>
                                            </span>
                                        </td>
                                        <td style="padding: 15px;" class="actions text-right">
                                            <?= $this->Html->link(__('<i class="fas fa-eye"></i> Ouvrir'), ['action' => 'manage', $session->uuid], ['escape' => false, 'class' => 'button button-small', 'style' => 'background: #34495e; border: none;']) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>