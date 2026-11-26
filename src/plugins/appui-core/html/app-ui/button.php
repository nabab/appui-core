<!-- POWER BUTTON -->
<div class="bbn-right-smargin">
  <bbn-context class="bbn-iblock bbn-p bbn-rel"
               :title="appMode"
               tag="div">
    <i slot="default"
       class="nf nf-fa-power_off"
       tabindex="-1"
       :style="{color: powerColor}"/>
    <div slot="content"
         class="bbn-padding">
      <div class="bbn-grid-fields">
        <div class="bbn-label"><?= _("Application name") ?></div>
        <div class="bbn-hspadding bbn-alt-background bbn-alt-text bbn-light bbn-radius"><?= $appname ?></div>
        <div class="bbn-label"><?= _("Installation type") ?></div>
        <div class="bbn-hspadding bbn-alt-background bbn-alt-text bbn-light bbn-radius"><?= $env ?></div>
        <div class="bbn-label"><?= _("Hostname") ?></div>
        <div class="bbn-hspadding bbn-alt-background bbn-alt-text bbn-light bbn-radius"><?= $hostname ?></div>
        <div class="bbn-label"><?= _("Server IP") ?></div>
        <div class="bbn-hspadding bbn-alt-background bbn-alt-text bbn-light bbn-radius"><?= $ip ?></div>
        <div class="bbn-label"><?= _("Client IP") ?></div>
        <div class="bbn-hspadding bbn-alt-background bbn-alt-text bbn-light bbn-radius"><?= $client ?></div>
        <div class="bbn-label"><?= _("Library version") ?></div>
        <div class="bbn-hspadding bbn-alt-background bbn-alt-text bbn-light bbn-radius"
             bbn-text="bbn.cp.version"/>
        <div class="bbn-label"><?= _("Cache version") ?></div>
        <div class="bbn-vmiddle">
          <div class="bbn-hspadding bbn-background-secondary bbn-secondary-text bbn-light bbn-radius"
               bbn-text="bbn.env.versions?.cache?.version"/>
          <div class="bbn-left-xsspace bbn-hspadding bbn-alt-background bbn-alt-text bbn-light bbn-radius"
               bbn-text="bbn.fn.formatDate(bbn.env.versions?.cache?.date || '', 'DD/MM/YYYY HH:mm:ss')"/>
        </div>
        <div class="bbn-label"><?= _("DB version") ?></div>
        <div class="bbn-vmiddle">
          <div class="bbn-hspadding bbn-background-tertiary bbn-tertiary-text bbn-light bbn-radius"
               bbn-text="bbn.env.versions?.db?.version"/>
          <div class="bbn-left-xsspace bbn-hspadding bbn-alt-background bbn-alt-text bbn-light bbn-radius"
              bbn-text="bbn.fn.formatDate(bbn.env.versions?.db?.date || '', 'DD/MM/YYYY HH:mm:ss')"/>
        </div>

        <div class="bbn-label"><?= _("Storage version") ?></div>
        <div class="bbn-vmiddle">
          <div class="bbn-hspadding bbn-bg-orange bbn-white bbn-light bbn-radius"
               bbn-text="bbn.env.versions?.storage?.version"/>
          <div class="bbn-left-xsspace bbn-hspadding bbn-alt-background bbn-alt-text bbn-light bbn-radius"
              bbn-text="bbn.fn.formatDate(bbn.env.versions?.storage?.date || '', 'DD/MM/YYYY HH:mm:ss')"/>
        </div>
      </div>
      <div class="bbn-flex-column bbn-grid-sgap bbn-top-smargin">
        <bbn-button @click="clearStorage"
                    icon="nf nf-md-sync_alert bbn-m"
                    label="<?= _("Set default view") ?>"/>
        <bbn-button bbn-if="appui.user.isAdmin"
                    @click="increaseStorageVersion"
                    icon="nf nf-md-harddisk_plus bbn-m"
                    label="<?= _("Increase Storage version") ?>"
                    style="border-color: var(--orange); color: var(--orange)"/>
        <bbn-button bbn-if="appui.user.isAdmin"
                    @click="increaseDbVersion"
                    icon="nf nf-md-database_plus bbn-m"
                    label="<?= _("Increase DB version") ?>"
                    class="bbn-tertiary-text-alt"
                    style="border-color: var(--tertiary-background)"/>
        <bbn-button bbn-if="appui.user.isAdmin"
                    @click="increaseCacheVersion"
                    icon="nf nf-md-head_plus bbn-m"
                    label="<?= _("Increase cache version") ?>"
                    class="bbn-secondary-text-alt"
                    style="border-color: var(--secondary-background)"/>
        <bbn-button bbn-if="appui.user.isAdmin"
                    @click="increaseVersions"
                    icon="nf nf-oct-versions bbn-m"
                    label="<?= _("Increase all versions") ?>"
                    class="bbn-primary-text-alt"
                    style="border-color: var(--primary-background)"/>
      </div>
    </div>
  </bbn-context>
</div>
