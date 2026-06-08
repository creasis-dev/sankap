<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 * @var bool $isCurrentUser
 */

// Formatage propre du nom de l'utilisateur
$fullName = trim(($user->first_name ?? '') . ' ' . $user->last_name);
if (empty($fullName)) {
    $fullName = $user->username;
}
?>

<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="profile-wrapper">
            
            <!-- EN-TÊTE DU PROFIL -->
            <header class="profile-header shadow-card">
                <div class="user-avatar-placeholder">
                    <?= strtoupper(mb_substr($user->last_name, 0, 1)) . strtoupper(mb_substr($user->first_name ?? $user->username, 0, 1)) ?>
                </div>
                <div class="header-meta">
                    <h1><?= h($fullName) ?></h1>
                    <p class="role-badge"><?= h($user->role) ?></p>
                    <p class="member-since">Membre depuis le <?= $user->created->format('d/m/Y') ?></p>
                </div>
            </header>

            <!-- ACTIONS : ACCESSIBLES SEULEMENT POUR L'USER COURANT -->
            <?php if ($isCurrentUser): ?>
                <div class="profile-actions no-print">
                    <?php if (!$user->email_verified): ?>
                        <?= $this->Form->postLink(
                            '<i class="fas fa-envelope-open-text"></i> Vérifier mon email',
                            ['action' => 'verifyEmail'],
                            ['escape' => false, 'class' => 'btn btn-verify-email']
                        ) ?>
                    <?php endif; ?>

                    <!-- <?= $this->Html->link(
                        '<i class="fas fa-user-edit"></i> Modifier mes informations',
                        ['action' => 'edit', $user->uuid],
                        ['escape' => false, 'class' => 'btn btn-edit-profile']
                    ) ?> -->

                    <?= $this->Html->link(
                        '<i class="fas fa-key"></i> Changer mon mot de passe',
                        ['action' => 'changePassword'],
                        ['escape' => false, 'class' => 'btn btn-password']
                    ) ?>
                </div>
            <?php endif; ?>

            <!-- GRILLE D'INFORMATIONS (Mobile: 1 col, Desktop: 2 cols) -->
            <div class="profile-grid">
                
                <!-- SECTION 1 : COORDONNÉES ACCÈS -->
                <section class="shadow-card">
                    <h2><i class="fas fa-id-card"></i> Identifiants et Contacts</h2>
                    <ul class="data-list">
                        <li>
                            <span class="label">Nom d'utilisateur</span>
                            <span class="value"><?= h($user->username) ?></span>
                        </li>
                        <li>
                            <span class="label">Adresse Email</span>
                            <span class="value">
                                <?= h($user->email) ?>
                                <?php if ($user->email_verified): ?>
                                    <span class="badge badge-success">Vérifié</span>
                                <?php else: ?>
                                    <span class="badge badge-warning">En attente</span>
                                <?php endif; ?>
                            </span>
                        </li>
                        <li>
                            <span class="label">ID Unique (UUID)</span>
                            <span class="value"><code class="uuid-text"><?= h($user->uuid) ?></code></span>
                        </li>
                    </ul>
                </section>

                <!-- SECTION 2 : DROITS & CONTEXTES -->
                <section class="shadow-card">
                    <h2><i class="fas fa-network-wired"></i> Contexte d'Affiliation</h2>
                    <ul class="data-list">
                        <li>
                            <span class="label">Entreprise</span>
                            <span class="value"><?= $user->hasValue('company') ? h($user->company->name) : 'Aucune' ?></span>
                        </li>
                        <li>
                            <span class="label">Agence rattachée</span>
                            <span class="value"><?= $user->hasValue('agency') ? h($user->agency->name) : 'Aucune' ?></span>
                        </li>
                        <li>
                            <span class="label">Caisse (Till)</span>
                            <span class="value"><?= $user->till_id ? 'Caisse #' . h($user->till_id) : 'Non assignée' ?></span>
                        </li>
                        <li>
                            <span class="label">Total Attributions</span>
                            <span class="value sub-metrics">
                                Entreprises (<?= $user->companies_assigned ?>) | Agences (<?= $user->agencies_assigned ?>)
                            </span>
                        </li>
                    </ul>
                </section>

                <!-- SECTION 3 : TRACING DE SESSION (PREND TOUTE LA LARGEUR EN DESKTOP) -->
                <section class="shadow-card full-width-desktop">
                    <h2><i class="fas fa-history"></i> Sécurité et Activité de session</h2>
                    <div class="session-flex">
                        <div class="session-box">
                            <span class="label">Statut Actuel</span>
                            <strong class="status-indicator status-<?= h($user->connection_status) ?>">
                                <?= ucfirst(h($user->connection_status)) ?>
                            </strong>
                        </div>
                        <div class="session-box">
                            <span class="label">Connexions simultanées</span>
                            <strong><?= $user->active_connections ?> active(s)</strong>
                        </div>
                        <div class="session-box">
                            <span class="label">Dernier accès enregistré</span>
                            <strong><?= $user->last_login ? $user->last_login->format('d/m/Y à H:i') : 'Aucun' ?></strong>
                        </div>
                        <div class="session-box wide">
                            <span class="label">Dernière action système</span>
                            <span class="action-trail"><?= $user->last_action ? h($user->last_action) : 'Aucun historique récent' ?></span>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>

<style>
    /* ==========================================================================
       BASE MOBILE FIRST
       ========================================================================== */
    .profile-wrapper { padding: 15px; display: flex; flex-direction: column; gap: 15px; font-family: system-ui, -apple-system, sans-serif; }
    .shadow-card { background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid #f0f0f0; }
    
    /* En-tête */
    .profile-header { display: flex; flex-direction: column; align-items: center; text-align: center; gap: 15px; }
    .user-avatar-placeholder { width: 70px; height: 70px; background: #34495e; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.4rem; letter-spacing: 1px; }
    .header-meta h1 { margin: 0; font-size: 1.5rem; color: #2c3e50; }
    .role-badge { display: inline-block; background: #ebf5fb; color: #2980b9; font-size: 0.8rem; font-weight: bold; padding: 4px 12px; border-radius: 20px; margin: 5px 0 0 0; text-transform: uppercase; }
    .member-since { margin: 5px 0 0 0; font-size: 0.8rem; color: #95a5a6; }

    /* Zone boutons d'actions */
    .profile-actions { display: flex; flex-direction: column; gap: 10px; width: 100%; }
    .btn { display: flex; align-items: center; justify-content: center; gap: 8px; padding: 12px; border-radius: 8px; font-weight: 6px; font-size: 0.95rem; text-decoration: none; transition: background 0.2s; border: none; cursor: pointer; text-align: center; width: 100%; }
    .btn-verify-email { background: #e67e22; color: #fff; }
    .btn-edit-profile { background: #3498db; color: #fff; }
    .btn-password { background: #f1f2f6; color: #2f3542; }
    .btn:hover { opacity: 0.9; }

    /* Listes de données */
    .profile-grid { display: flex; flex-direction: column; gap: 15px; }
    .profile-grid h2 { margin: 0 0 15px 0; font-size: 1.1rem; color: #2c3e50; border-bottom: 2px solid #f1f2f6; padding-bottom: 8px; }
    .data-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 12px; }
    .data-list li { display: flex; flex-direction: column; gap: 4px; border-bottom: 1px solid #f8f9fa; padding-bottom: 8px; }
    .data-list li:last-child { border: none; padding-bottom: 0; }
    .data-list .label { font-size: 0.8rem; color: #888; text-transform: uppercase; }
    .data-list .value { font-size: 0.95rem; color: #333; word-break: break-word; }
    .uuid-text { font-family: monospace; background: #f1f2f6; padding: 2px 6px; border-radius: 4px; font-size: 0.85rem; }

    /* Badges de statut */
    .badge { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: bold; margin-left: 5px; }
    .badge-success { background: #2ecc71; color: white; }
    .badge-warning { background: #f1c40f; color: #333; }

    /* Blocs de session */
    .session-flex { display: flex; flex-direction: column; gap: 12px; }
    .session-box { background: #f8f9fa; padding: 12px; border-radius: 8px; display: flex; flex-direction: column; gap: 4px; }
    .session-box .label { font-size: 0.75rem; color: #7f8c8d; text-transform: uppercase; }
    .status-indicator { font-weight: bold; }
    .status-online { color: #2ecc71; }
    .status-offline { color: #7f8c8d; }
    .status-away { color: #f1c40f; }
    .status-locked { color: #e74c3c; }
    .action-trail { font-style: italic; color: #57606f; font-size: 0.9rem; }

    /* ==========================================================================
       MEDIA QUERIES : ADAPTATION DESKTOP (Écrans >= 768px)
       ========================================================================== */
    @media (min-width: 768px) {
        .profile-wrapper { max-width: 1100px; margin: 0 auto; padding: 30px; gap: 25px; }
        
        /* En-tête horizontal */
        .profile-header { flex-direction: row; text-align: left; padding: 25px; gap: 25px; }
        .user-avatar-placeholder { width: 90px; height: 90px; font-size: 1.8rem; }
        .header-meta h1 { font-size: 1.8rem; }

        /* Boutons alignés à droite horizontalement */
        .profile-actions { flex-direction: row; justify-content: flex-end; gap: 15px; }
        .btn { width: auto; padding: 10px 20px; font-size: 0.9rem; }

        /* Passage en Grille 2 colonnes */
        .profile-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 25px; }
        .full-width-desktop { grid-column: span 2; }

        /* Alignement en ligne pour les items de liste */
        .data-list li { flex-direction: row; justify-content: space-between; align-items: center; padding-bottom: 12px; }
        .data-list .label { min-width: 150px; }
        .data-list .value { text-align: right; }

        /* Distribution en ligne pour l'activité de session */
        .session-flex { flex-direction: row; flex-wrap: wrap; gap: 15px; }
        .session-box { flex: 1; min-width: 200px; }
        .session-box.wide { flex: 1 1 100%; } /* Prend toute la ligne du flex */
    }
</style>