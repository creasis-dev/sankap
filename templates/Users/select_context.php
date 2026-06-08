<h3>Bienvenue sur SNK Ultra</h3>
<p>Veuillez choisir votre espace de travail :</p>

<?= $this->Form->create() ?>
    <div class="row">
        <?php foreach ($agencies as $ua): ?>
            <div class="col-md-4">
                <div class="card shadow-sm mb-3">
                    <div class="card-body text-center">
                        <h5><?= h($ua->agency->name) ?></h5>
                        <small class="text-muted"><?= h($ua->agency->city) ?></small>
                        <br><br>
                        <?= $this->Form->button('Accéder', [
                            'name' => 'agency_id', 
                            'value' => $ua->agency_id, 
                            'class' => 'btn btn-primary btn-sm'
                        ]) ?>
                        <?= $this->Form->hidden('company_id', ['value' => $ua->agency->company_id]) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?= $this->Form->end() ?>