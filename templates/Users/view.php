<?php
$session = $this->request->getSession();
$role = $session->read('Config.role');
$currentAgency = $session->read('Config.agency_id');
$currentCompany = $session->read('Config.company_id');

/**
 * Helper logique pour éviter de répéter les conditions complexes
 */
$isOwner = ($role === 'owner');
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 * @var iterable $agencies Listes des agences passée depuis le contrôleur [id => name]
 * @var \App\Model\Entity\User $currentUser L'utilisateur actuellement connecté (Identity)
 */

// Formatage propre du nom complet
$fullName = trim(($user->first_name ?? '') . ' ' . $user->last_name);
if (empty($fullName)) {
    $fullName = $user->username;
}

// Vérification si l'utilisateur connecté est le propriétaire du système
?>

<div class="row">
    <!-- BARRE LATÉRALE (SIDEBAR) -->
    <?= $this->element('sidebar') ?>
    
    <!-- CONTENU PRINCIPAL -->
    <div class="column column-80">
        <div class="users view content">
            
            <!-- BANNIÈRE D'EN-TÊTE -->
            <div class="dashboard-header-banner" style="background: #2c3e50; color: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                <div>
                    <h2 style="margin: 0; color: white;"><?= h($fullName) ?></h2>
                    <p style="margin: 5px 0 0 0; opacity: 0.8;">
                        <i class="fas fa-tag"></i> Rôle : <strong style="text-transform: uppercase; letter-spacing: 0.5px;"><?= h($user->role) ?></strong>
                    </p>
                </div>
                <div class="actions" style="display: flex; gap: 10px; align-items: center;">
                    <!-- BOUTON RESERVÉ STRICTEMENT AU ROLE OWNER -->
                    <?php if ($isOwner): ?>
                        <button type="button" class="button" id="openRoleModalBtn" style="background-color: #e67e22; color: white; border-color: #d35400;">
                            <i class="fas fa-user-shield"></i> Modifier le rôle
                        </button>
                    <?php endif; ?>
                    
                    <?= $this->Html->link(__('<i class="fas fa-edit"></i> Modifier'), ['action' => 'edit', $user->uuid], ['escape' => false, 'class' => 'button button-outline', 'style' => 'color: white; border-color: white; margin: 0;']) ?>
                </div>
            </div>

            <!-- GRILLE PRINCIPALE (INFORMATIONS ET AFFECTATIONS) -->
            <div class="row">
                <!-- BLOC INFORMATIONS GÉNÉRALES -->
                <div class="column">
                    <div class="card" style="border: 1px solid #eee; padding: 20px; border-radius: 8px; height: 100%; background: #fff;">
                        <h4 style="border-bottom: 2px solid #3498db; padding-bottom: 10px; margin-top: 0; color: #2c3e50;">
                            <i class="fas fa-user"></i> Informations
                        </h4>
                        <table class="table-compact" style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <th style="text-align: left; padding: 8px 0; color: #7f8c8d;">Email</th>
                                <td style="padding: 8px 0;"><?= h($user->email) ?></td>
                            </tr>
                            <tr>
                                <th style="text-align: left; padding: 8px 0; color: #7f8c8d;">Username</th>
                                <td style="padding: 8px 0;"><?= h($user->username) ?></td>
                            </tr>
                            <tr>
                                <th style="text-align: left; padding: 8px 0; color: #7f8c8d;">Statut</th>
                                <td style="padding: 8px 0;">
                                    <span class="badge status-<?= h($user->connection_status) ?>" style="font-weight: bold; text-transform: capitalize;">
                                        <?= h($user->connection_status) ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th style="text-align: left; padding: 8px 0; color: #7f8c8d;">Créé le</th>
                                <td style="padding: 8px 0;"><?= h($user->created->format('d/m/Y H:i')) ?></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- BLOC AFFECTATION MÉTIR -->
                <div class="column">
                    <div class="card" style="border: 1px solid #eee; padding: 20px; border-radius: 8px; height: 100%; background: #fff;">
                        <h4 style="border-bottom: 2px solid #9b59b6; padding-bottom: 10px; margin-top: 0; color: #2c3e50;">
                            <i class="fas fa-map-marker-alt"></i> Affectation
                        </h4>
                        <div style="text-align: center; padding: 20px 0;">
                            <?php if ($user->role === 'supervisor'): ?>
                                <i class="fas fa-globe" style="font-size: 3rem; color: #3498db;"></i>
                                <h3 style="margin-top: 10px; color: #2c3e50;"><?= __('Superviseur Général') ?></h3>
                                <p class="text-muted" style="color: #7f8c8d; margin: 0;"><?= __('Périmètre Multi-Agences') ?></p>
                            <?php elseif ($user->hasValue('agency')): ?>
                                <i class="fas fa-store" style="font-size: 3rem; color: #2ecc71;"></i>
                                <h3 style="margin-top: 10px; color: #2c3e50;"><?= h($user->agency->name) ?></h3>
                                <p class="text-muted" style="color: #7f8c8d; margin-bottom: 10px;"><?= h($user->agency->city ?? 'Ville non renseignée') ?></p>
                                <?= $this->Html->link('Voir l\'agence', ['controller' => 'Agencies', 'action' => 'view', $user->agency->uuid], ['class' => 'button button-clear', 'style' => 'padding: 0; height: auto; line-height: normal;']) ?>
                            <?php else: ?>
                                <i class="fas fa-building" style="font-size: 3rem; color: #9b59b6;"></i>
                                <h3 style="margin-top: 10px; color: #2c3e50;"><?= __('Siège Social') ?></h3>
                                <p class="text-muted" style="color: #7f8c8d; margin: 0;"><?= __('Administration Centrale') ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- BLOC ACTIVITÉ RÉCENTE -->
            <div class="row" style="margin-top: 20px;">
                <div class="column">
                    <div class="card" style="border: 1px solid #eee; padding: 20px; border-radius: 8px; background: #fff;">
                        <h4 style="margin-top: 0; color: #2c3e50;"><i class="fas fa-history"></i> <?= __('Activité Récente') ?></h4>
                        <?php if ($user->last_action): ?>
                            <p style="margin: 0; font-style: italic; color: #34495e;"><?= h($user->last_action) ?></p>
                            <small style="color: #95a5a6;">Dernière mise à jour système le <?= $user->modified->format('d/m/Y à H:i') ?></small>
                        <?php else: ?>
                            <p class="text-muted" style="color: #7f8c8d; margin: 0;"><?= __('Aucune activité enregistrée récemment.') ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- ==========================================================================
     STRUCTURE DE LA FENÊTRE MODALE (UN_UNIQUEMENT CHARGÉE SI L'USER EST OWNER)
     ========================================================================== -->
<?php if ($isOwner): ?>
<div id="roleModal" class="custom-modal">
    <div class="modal-content card">
        <div class="modal-header">
            <h3><i class="fas fa-user-shield"></i> Modifier le rôle de l'utilisateur</h3>
            <span class="close-modal-btn">&times;</span>
        </div>
        
        <?= $this->Form->create($user, ['url' => ['action' => 'changeRole', $user->id], 'id' => 'change-role-form']) ?>
            <div class="modal-body" style="padding: 20px 0;">
                <p style="margin-top: 0; color: #34495e;">Sélectionnez le nouveau rôle système pour <strong><?= h($fullName) ?></strong> :</p>
                
                <!-- CHAMP DU RÔLE -->
                <div class="input-group" style="margin-top: 15px;">
                    <label for="role-selector" style="font-weight: bold; display: block; margin-bottom: 6px; color: #2c3e50; font-size: 0.9rem;">Rôle système</label>
                    <?= $this->Form->control('role', [
                        'type' => 'select',
                        'id' => 'role-selector',
                        'label' => false,
                        'options' => [
                            'supervisor' => 'Superviseur multi agence',
                            'manager' => 'Chef d\'agence',
                            'cashier' => 'Caissier(e) d\'agence',
                            'deliver' => 'Pointeur d\'agence'
                        ],
                        'default' => $user->role,
                        'style' => 'width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #ccc; font-size: 1rem; background: #fff;'
                    ]) ?>
                </div>

                <!-- CHAMP D'AFFECTATION D'AGENCE (CONSTRUCTEUR VISUEL INTERACTIF) -->
                <div class="input-group" id="agency-select-container" style="margin-top: 20px; display: none;">
                    <label for="agency-selector" style="font-weight: bold; display: block; margin-bottom: 6px; color: #2c3e50; font-size: 0.9rem;">Affecter à l'agence</label>
                    <?= $this->Form->control('agency_id', [
                        'type' => 'select',
                        'id' => 'agency-selector',
                        'label' => false,
                        'options' => $agencies,
                        'empty' => '-- Sélectionner l\'agence de rattachement --',
                        'default' => $user->agency_id,
                        'style' => 'width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #ccc; font-size: 1rem; background: #fff;'
                    ]) ?>
                    <small style="color: #7f8c8d; display: block; margin-top: 4px;">Ce rôle requiert obligatoirement l'ancrage à une agence physique.</small>
                </div>
            </div>
            
            <!-- FOOTER DE LA MODALE -->
            <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid #eee; padding-top: 15px; margin-top: 10px;">
                <button type="button" class="button button-outline close-modal-btn-cancel" style="margin: 0;">Annuler</button>
                <button type="submit" class="button" style="margin: 0; background: #2ecc71; border-color: #27ae60;">Enregistrer le rôle</button>
            </div>
        <?= $this->Form->end() ?>
    </div>
</div>

<!-- STYLES DE LA MODALE -->
<style>
.custom-modal {
    display: none; 
    position: fixed; 
    z-index: 9999; 
    left: 0;
    top: 0;
    width: 100%; 
    height: 100%; 
    background-color: rgba(0, 0, 0, 0.55);
    align-items: center;
    justify-content: center;
    padding: 20px;
    box-sizing: border-box;
}
.custom-modal.is-active {
    display: flex;
}
.modal-content {
    background-color: #fff;
    padding: 25px;
    border-radius: 10px;
    width: 100%;
    max-width: 520px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    animation: modalSlideDown 0.25s ease-out;
    box-sizing: border-box;
}
.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #eee;
    padding-bottom: 12px;
}
.modal-header h3 { margin: 0; font-size: 1.25rem; color: #2c3e50; }
.close-modal-btn {
    font-size: 2rem;
    font-weight: bold;
    color: #b2bec3;
    cursor: pointer;
    line-height: 1;
}
.close-modal-btn:hover { color: #2d3436; }

/* Badges d'état de présence */
.badge { padding: 3px 10px; border-radius: 20px; font-size: 0.8rem; color: #fff; }
.status-online { background-color: #2ecc71; }
.status-offline { background-color: #95a5a6; }
.status-away { background-color: #f1c40f; color: #333; }
.status-locked { background-color: #e74c3c; }

@keyframes modalSlideDown {
    from { transform: translateY(-20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}
</style>

<!-- CODE COMPORTEMENTAL JAVASCRIPT -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('roleModal');
    const openBtn = document.getElementById('openRoleModalBtn');
    const closeBtns = document.querySelectorAll('.close-modal-btn, .close-modal-btn-cancel');
    
    const roleSelector = document.getElementById('role-selector');
    const agencyContainer = document.getElementById('agency-select-container');
    const agencySelector = document.getElementById('agency-selector');

    // 1. LOGIQUE D'OUVERTURE ET FERMETURE DE LA MODALE
    if (openBtn) {
        openBtn.addEventListener('click', function() {
            modal.classList.add('is-active');
            toggleAgencyField(); // Ajuste l'affichage à l'ouverture selon la valeur actuelle
        });
    }

    closeBtns.forEach(btn => {
        btn.addEventListener('click', () => modal.classList.remove('is-active'));
    });

    window.addEventListener('click', (e) => {
        if (e.target === modal) modal.classList.remove('is-active');
    });

    // 2. LOGIQUE D'AFFICHAGE DYNAMIQUE DES CHAMPS
    function toggleAgencyField() {
        const selectedRole = roleSelector.value;
        
        // Rôles listés qui exigent la liaison d'une agence
        const agencyRequiredRoles = ['manager', 'cashier', 'deliver'];

        if (agencyRequiredRoles.includes(selectedRole)) {
            // Affichage du champ agence
            agencyContainer.style.display = 'block';
            agencySelector.setAttribute('required', 'required');
        } else {
            // Rôle superviseur (ou autre) : on cache et vide la valeur
            agencyContainer.style.display = 'none';
            agencySelector.removeAttribute('required');
            agencySelector.value = ''; 
        }
    }

    // Écouteur sur les changements de sélection du rôle
    roleSelector.addEventListener('change', toggleAgencyField);
});
</script>
<?php endif; ?>