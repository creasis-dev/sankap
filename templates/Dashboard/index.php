
<div class="row">
    <?= $this->element('sidebar') ?>
    <div class="column column-80">
        <div class="companies form content">
          <?= $this->App->getGreeting() ?>, <?= __('{0} ! je suis ravi de te revoir', h($thisUser->first_name)) ?>
        </div>
    </div>
</div>
