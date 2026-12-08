/* GDC — Gestion des Compétences · jQuery 3.7 */
$(function () {

    /* ---------- Confirmations ---------- */
    $(document).on('submit', 'form[data-confirm]', function (e) {
        if (!confirm($(this).data('confirm'))) e.preventDefault();
    });
    $(document).on('click', 'button[data-confirm-bouton]', function (e) {
        if (!confirm($(this).data('confirm-bouton'))) e.preventDefault();
    });

    /* ---------- Aperçu d'une photo choisie ---------- */
    $('input[type=file][data-apercu]').on('change', function () {
        const f = this.files[0];
        if (!f) return;
        if (!/^image\/(jpeg|png|webp)$/.test(f.type)) {
            alert('Choisissez une image JPG, PNG ou WEBP.');
            this.value = '';
            return;
        }
        if (f.size > 2 * 1024 * 1024) {
            alert('Image trop lourde (2 Mo maximum).');
            this.value = '';
            return;
        }
        const cible = $($(this).data('apercu'));
        const lecteur = new FileReader();
        lecteur.onload = (ev) => { cible.attr('src', ev.target.result).removeClass('d-none'); $('#initiales').addClass('d-none'); };
        lecteur.readAsDataURL(f);
    });

    /* ---------- Case « poste actuel » : désactive la date de fin ---------- */
    $('input[data-desactive]').on('change', function () {
        $($(this).data('desactive')).prop('disabled', this.checked).val(this.checked ? '' : $($(this).data('desactive')).val());
    });

    /* ---------- Listes avec recherche (Tom Select) ---------- */
    document.querySelectorAll('select[data-recherche]').forEach((el) => {
        new TomSelect(el, {
            plugins: el.multiple ? ['remove_button'] : [],
            placeholder: el.dataset.placeholder || 'Rechercher…',
            maxOptions: 200,
        });
    });

    /* ---------- Formulaire d'offre : lignes de compétences ---------- */
    $('#ajouter-competence').on('click', function () {
        const modele = $('#lignes-competences .ligne-competence').first().clone();
        modele.find('select[name="comp[]"]').val('');
        modele.find('select[name="niv[]"]').val('2');
        $('#lignes-competences').append(modele);
    });
    $(document).on('click', '[data-retirer-ligne]', function () {
        const lignes = $('#lignes-competences .ligne-competence');
        if (lignes.length > 1) $(this).closest('.ligne-competence').remove();
        else lignes.find('select[name="comp[]"]').val('');
    });

    /* ---------- Test psychotechnique : chronomètre ---------- */
    const $chrono = $('#chrono');
    if ($chrono.length) {
        const $form = $('#form-test');
        const total = $('.question').length;
        const fin = Date.now() + Number($chrono.data('secondes')) * 1000;
        let envoye = false;

        const compter = () => {
            const n = $form.find('input[type=radio]:checked').length;
            $('#compteur-reponses').text(`${n} / ${total} réponses`);
            return n;
        };
        $form.on('change', 'input[type=radio]', compter);

        const tic = () => {
            const reste = Math.max(0, Math.round((fin - Date.now()) / 1000));
            const mm = String(Math.floor(reste / 60)).padStart(2, '0');
            const ss = String(reste % 60).padStart(2, '0');
            $chrono.find('span').text(`${mm}:${ss}`);
            $chrono.toggleClass('urgent', reste <= 60);
            if (reste === 0 && !envoye) {
                envoye = true;
                alert('Temps écoulé : vos réponses vont être envoyées.');
                $form.off('submit').trigger('submit');
                return;
            }
            setTimeout(tic, 500);
        };
        tic();

        $form.on('submit', function (e) {
            if (envoye) return;
            const manquantes = total - compter();
            if (manquantes > 0 && !confirm(`Il reste ${manquantes} question(s) sans réponse. Terminer quand même ?`)) {
                e.preventDefault();
                return;
            }
            envoye = true;
        });
        window.addEventListener('beforeunload', (e) => {
            if (!envoye) { e.preventDefault(); e.returnValue = ''; }
        });
    }
});
