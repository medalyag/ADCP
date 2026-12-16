<div class="page-head"><h1>Sauvegarde de la base de données</h1></div>
<section class="card">
    <p>Téléchargez une copie complète des données du site : projets, événements, actualités, messages, offres de partenariat et comptes.</p>
    <div class="alert warn" role="note"><strong>Ce fichier est sensible.</strong> Il contient les messages reçus et les comptes de l'équipe (mots de passe chiffrés). Gardez-le sur un appareil protégé, ne l'envoyez jamais par messagerie.</div>
    <ul>
        <li>Faites une sauvegarde <strong>chaque semaine</strong>, et avant chaque mise à jour du site.</li>
        <li>Les images envoyées (dossier <code>uploads/</code>) ne sont pas dans ce fichier : copiez-les aussi.</li>
        <li>Pour restaurer : importez le fichier <code>.sql</code> dans phpMyAdmin (onglet Importer).</li>
    </ul>
    <form method="post" action="<?= e(url('/admin/sauvegarde/telecharger')) ?>">
        <?= csrf_field() ?>
        <div class="field"><label for="bk-pw">Mot de passe actuel (nécessaire pour télécharger)</label>
            <input id="bk-pw" name="current_password" type="password" required autocomplete="current-password"></div>
        <div class="form-actions"><button class="btn" type="submit"><i class="fas fa-download"></i> Télécharger la sauvegarde</button></div>
    </form>
</section>
