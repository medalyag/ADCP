/* ADCP - éditeur de texte riche (sans dépendance, sans HTML intégré : compatible CSP).
   Les boutons agissent sur le texte comme dans un traitement de texte. Le serveur RE-NETTOIE
   tout ce qui est envoyé : l'éditeur n'est qu'un confort, jamais une protection. */
(function () {
    'use strict';
    var TOOLS = [
        ['undo', 'Annuler', '↶'], ['redo', 'Rétablir', '↷'], '|',
        ['p', 'Paragraphe', 'Texte'], ['h2', 'Titre', 'Titre'], ['h3', 'Sous-titre', 'Sous-titre'], '|',
        ['bold', 'Gras', 'G', 'rte-b'], ['italic', 'Italique', 'I', 'rte-i'], ['underline', 'Souligné', 'S', 'rte-u'], '|',
        ['ul', 'Liste à puces', '• Liste'], ['ol', 'Liste numérotée', '1. Liste'], '|',
        ['left', 'Aligner à gauche', '⬅'], ['center', 'Centrer', '↔'], ['right', 'Aligner à droite', '➡'], ['justify', 'Justifier', '☰'], '|',
        ['quote', 'Citation', '❝ Citation'], ['callout', 'Bloc de mise en évidence', 'Encadré'], '|',
        ['link', 'Insérer un lien', 'Lien'], ['unlink', 'Retirer le lien', 'Délier'], ['image', 'Insérer une image', 'Image'], ['clear', 'Effacer la mise en forme', 'Effacer']
    ];

    function csrf() {
        var i = document.querySelector('input[name="_csrf"]');
        return i ? i.value : '';
    }
    function cmd(name, value) { document.execCommand(name, false, value || null); }

    function blockOf(root) {
        var sel = window.getSelection();
        if (!sel.rangeCount) { return null; }
        var n = sel.anchorNode;
        while (n && n !== root) {
            if (n.nodeType === 1 && /^(P|H2|H3|H4|BLOCKQUOTE|DIV|LI)$/.test(n.nodeName)) { return n; }
            n = n.parentNode;
        }
        return null;
    }

    function build(textarea) {
        var wrap = document.createElement('div');
        wrap.className = 'rte';
        var bar = document.createElement('div');
        bar.className = 'rte-bar';
        bar.setAttribute('role', 'toolbar');
        bar.setAttribute('aria-label', 'Mise en forme');
        var area = document.createElement('div');
        area.className = 'rte-area detail-body';
        area.contentEditable = 'true';
        area.setAttribute('role', 'textbox');
        area.setAttribute('aria-multiline', 'true');
        var label = document.querySelector('label[for="' + textarea.id + '"]');
        area.setAttribute('aria-label', label ? label.textContent : 'Texte');
        area.innerHTML = textarea.value || '<p><br></p>';
        var msg = document.createElement('p');
        msg.className = 'rte-msg muted';
        msg.setAttribute('role', 'status');
        var file = document.createElement('input');
        file.type = 'file'; file.accept = 'image/jpeg,image/png,image/webp'; file.hidden = true;

        function say(t) { msg.textContent = t || ''; }

        function insertImage() { file.click(); }
        file.addEventListener('change', function () {
            if (!file.files.length) { return; }
            var fd = new FormData();
            fd.append('image', file.files[0]);
            fd.append('_csrf', csrf());
            say('Envoi de l\'image…');
            fetch(textarea.getAttribute('data-upload') || '', { method: 'POST', body: fd, credentials: 'same-origin' })
                .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
                .then(function (res) {
                    if (!res.ok || !res.j.url) { say((res.j && res.j.error) || 'Échec de l\'envoi.'); return; }
                    var alt = window.prompt('Description de l\'image (pour les malvoyants) :', '') || '';
                    area.focus();
                    var img = '<img src="' + res.j.url.replace(/"/g, '') + '" alt="' + alt.replace(/[<>"&]/g, '') + '">';
                    cmd('insertHTML', img + '<p><br></p>');
                    say('Image ajoutée.');
                })
                .catch(function () { say('Échec de l\'envoi.'); });
            file.value = '';
        });

        var actions = {
            p: function () { cmd('formatBlock', 'p'); },
            h2: function () { cmd('formatBlock', 'h2'); },
            h3: function () { cmd('formatBlock', 'h3'); },
            bold: function () { cmd('bold'); }, italic: function () { cmd('italic'); }, underline: function () { cmd('underline'); },
            ul: function () { cmd('insertUnorderedList'); }, ol: function () { cmd('insertOrderedList'); },
            left: function () { cmd('justifyLeft'); }, center: function () { cmd('justifyCenter'); },
            right: function () { cmd('justifyRight'); }, justify: function () { cmd('justifyFull'); },
            quote: function () { cmd('formatBlock', 'blockquote'); },
            callout: function () {
                var b = blockOf(area);
                if (b && b.nodeName === 'DIV' && b.classList.contains('callout')) { cmd('formatBlock', 'p'); return; }
                cmd('formatBlock', 'div');
                b = blockOf(area);
                if (b && b.nodeName === 'DIV') { b.className = 'callout'; }
            },
            link: function () {
                var url = window.prompt('Adresse du lien (https://…) :', 'https://');
                if (!url) { return; }
                if (!/^(https?:\/\/|mailto:|tel:)/i.test(url.trim())) { say('Le lien doit commencer par https://, mailto: ou tel:'); return; }
                cmd('createLink', url.trim());
            },
            unlink: function () { cmd('unlink'); },
            image: insertImage,
            clear: function () { cmd('removeFormat'); cmd('formatBlock', 'p'); },
            undo: function () { cmd('undo'); }, redo: function () { cmd('redo'); }
        };

        TOOLS.forEach(function (t) {
            if (t === '|') { var s = document.createElement('span'); s.className = 'rte-sep'; s.setAttribute('aria-hidden', 'true'); bar.appendChild(s); return; }
            var b = document.createElement('button');
            b.type = 'button';
            b.className = 'rte-btn';
            b.title = t[1];
            b.setAttribute('aria-label', t[1]);
            b.textContent = t[2];
            if (t[3]) { b.className += ' ' + t[3]; }
            b.addEventListener('mousedown', function (e) { e.preventDefault(); }); // garde la sélection
            b.addEventListener('click', function () { area.focus(); actions[t[0]](); sync(); });
            bar.appendChild(b);
        });

        // Collage : texte brut uniquement (évite les mises en forme parasites venues de Word/web)
        area.addEventListener('paste', function (e) {
            e.preventDefault();
            var text = (e.clipboardData || window.clipboardData).getData('text/plain');
            cmd('insertText', text);
        });
        area.addEventListener('drop', function (e) { e.preventDefault(); });
        try { document.execCommand('defaultParagraphSeparator', false, 'p'); document.execCommand('styleWithCSS', false, false); } catch (e) { /* ignoré */ }

        function sync() { textarea.value = area.innerHTML; }
        area.addEventListener('input', sync);
        area.addEventListener('blur', sync);
        if (textarea.form) { textarea.form.addEventListener('submit', sync, true); }

        textarea.hidden = true;
        wrap.appendChild(bar); wrap.appendChild(area); wrap.appendChild(msg); wrap.appendChild(file);
        textarea.parentNode.insertBefore(wrap, textarea);
        sync();
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('textarea[data-richtext]').forEach(build);
    });
})();
