import './bootstrap';
import { animate } from 'motion/mini';

const slugify = (value) => value
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .toLowerCase()
    .trim()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-+|-+$/g, '');

document.addEventListener('DOMContentLoaded', () => {
    const revealElements = document.querySelectorAll('[data-reveal]');

    if (
        revealElements.length
        && 'IntersectionObserver' in window
        && !window.matchMedia('(prefers-reduced-motion: reduce)').matches
    ) {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;

                animate(entry.target, {
                    opacity: [0, 1],
                    transform: ['translateY(18px)', 'translateY(0px)'],
                }, {
                    duration: 0.55,
                    ease: 'ease-out',
                });
                observer.unobserve(entry.target);
            });
        }, {
            rootMargin: '0px 0px -48px 0px',
            threshold: 0.12,
        });

        revealElements.forEach((element) => revealObserver.observe(element));
    }

    const title = document.querySelector('[data-slug-source]');
    const slug = document.querySelector('[data-slug-target]');
    let slugEdited = Boolean(slug?.value);

    slug?.addEventListener('input', () => { slugEdited = true; });
    title?.addEventListener('input', () => {
        if (slug && !slugEdited) slug.value = slugify(title.value);
    });

    const categoryName = document.querySelector('[data-category-name]');
    const categorySlug = document.querySelector('[data-category-slug]');
    let categorySlugEdited = Boolean(categorySlug?.value);

    categorySlug?.addEventListener('input', () => { categorySlugEdited = true; });
    categoryName?.addEventListener('input', () => {
        if (categorySlug && !categorySlugEdited) categorySlug.value = slugify(categoryName.value);
    });

    const sectionName = document.querySelector('[data-section-name]');
    const sectionSlug = document.querySelector('[data-section-slug]');
    let sectionSlugEdited = Boolean(sectionSlug?.value);

    sectionSlug?.addEventListener('input', () => { sectionSlugEdited = true; });
    sectionName?.addEventListener('input', () => {
        if (sectionSlug && !sectionSlugEdited) sectionSlug.value = slugify(sectionName.value);
    });

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) event.preventDefault();
        });
    });

    const editor = document.querySelector('#body[data-media-upload]');

    if (editor && window.tinymce) {
        window.tinymce.init({
            selector: '#body',
            license_key: 'gpl',
            height: 450,
            menubar: false,
            plugins: 'lists link image table code wordcount',
            toolbar: 'blocks | bold italic underline | bullist numlist blockquote | link image table | undo redo | code',
            block_formats: 'Párrafo=p; Encabezado 2=h2; Encabezado 3=h3; Encabezado 4=h4',
            content_style: 'body { font-family: Georgia, serif; font-size: 17px; line-height: 1.7; color: #1d211e; }',
            images_upload_handler: async (blobInfo) => {
                const formData = new FormData();
                formData.append('file', blobInfo.blob(), blobInfo.filename());

                const response = await fetch(editor.dataset.mediaUpload, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        Accept: 'application/json',
                    },
                    body: formData,
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'No se pudo subir la imagen.');
                }

                return result.location;
            },
        });
    }

    const organizationSave = document.querySelector('[data-save-organization]');
    const organizationStatus = document.querySelector('[data-organization-status]');
    const featuredTarget = document.querySelector('[data-featured-target]');

    if (organizationSave && featuredTarget) {
        let draggedCard = null;
        const dropZones = [...document.querySelectorAll('[data-section-dropzone]')];

        document.querySelectorAll('[data-article-card]').forEach((card) => {
            card.addEventListener('dragstart', (event) => {
                draggedCard = card;
                card.classList.add('is-dragging');
                event.dataTransfer.effectAllowed = 'move';
                event.dataTransfer.setData('text/plain', card.dataset.articleId);
            });

            card.addEventListener('dragend', () => {
                card.classList.remove('is-dragging');
                dropZones.forEach((zone) => zone.classList.remove('is-drag-over'));
                draggedCard = null;
            });
        });

        document.querySelectorAll('[data-assign-article]').forEach((select) => {
            select.addEventListener('change', () => {
                const zone = dropZones.find((item) => item.dataset.sectionId === select.value);
                const card = select.closest('[data-article-card]');

                if (!zone || !card) return;

                moveCardToZone(card, zone);
                select.value = '';
            });
        });

        dropZones.forEach((zone) => {
            zone.addEventListener('dragover', (event) => {
                event.preventDefault();
                event.dataTransfer.dropEffect = 'move';
                zone.classList.add('is-drag-over');
            });

            zone.addEventListener('dragleave', (event) => {
                if (!zone.contains(event.relatedTarget)) zone.classList.remove('is-drag-over');
            });

            zone.addEventListener('drop', (event) => {
                event.preventDefault();
                zone.classList.remove('is-drag-over');

                const articleId = event.dataTransfer.getData('text/plain');
                if (!draggedCard || !articleId) return;

                const targetCard = event.target.closest('[data-article-card]');
                moveCardToZone(draggedCard, zone, targetCard, articleId);
            });
        });

        function moveCardToZone(card, zone, targetCard = null, articleId = card.dataset.articleId) {
            const fromLibrary = Boolean(card.closest('[data-article-library]'));
            const cardToMove = fromLibrary ? card.cloneNode(true) : card;

            document.querySelectorAll(`[data-section-dropzone] [data-article-id="${articleId}"]`).forEach((existingCard) => {
                if (existingCard !== cardToMove) existingCard.remove();
            });

            if (targetCard && targetCard !== cardToMove && targetCard.parentElement === zone) {
                zone.insertBefore(cardToMove, targetCard);
            } else {
                zone.append(cardToMove);
            }

            if (fromLibrary) {
                cardToMove.querySelector('[data-feature-for]')?.addEventListener('click', setFeaturedFromButton);
            }

            dropZones.forEach(updateDropHint);
        }

        function updateDropHint(zone) {
            const hint = zone.querySelector('[data-drop-hint]');
            if (hint) hint.hidden = Boolean(zone.querySelector('[data-article-card]'));

            const count = zone.querySelectorAll('[data-article-card]').length;
            const countLabel = document.querySelector(`[data-section-count="${zone.dataset.sectionId}"]`);
            if (countLabel) countLabel.textContent = `${count} ${count === 1 ? 'historia' : 'historias'}`;
        }

        function setFeaturedFromButton(event) {
            const button = event.currentTarget;
            const articleId = button.dataset.featureFor;
            const sourceCard = document.querySelector(`[data-article-library] [data-article-id="${articleId}"]`);
            const articleTitle = sourceCard?.dataset.title || document.querySelector(`[data-article-id="${articleId}"]`)?.dataset.title || 'Noticia seleccionada';

            featuredTarget.dataset.articleId = articleId;
            featuredTarget.innerHTML = '';
            const heading = document.createElement('strong');
            heading.textContent = articleTitle;
            const label = document.createElement('span');
            label.textContent = 'Noticia principal';
            featuredTarget.append(heading, label);

            document.querySelectorAll('[data-feature-for]').forEach((control) => {
                const selected = control.dataset.featureFor === articleId;
                control.classList.toggle('is-featured', selected);
                control.setAttribute('aria-pressed', String(selected));
                control.setAttribute('aria-label', selected ? 'Es la noticia principal' : 'Elegir como noticia principal');
            });
        }

        document.querySelectorAll('[data-feature-for]').forEach((button) => {
            button.addEventListener('click', setFeaturedFromButton);
        });

        organizationSave.addEventListener('click', async () => {
            const sections = dropZones.map((zone) => ({
                id: Number(zone.dataset.sectionId),
                articles: [...zone.querySelectorAll('[data-article-card]')].map((card) => Number(card.dataset.articleId)),
            }));

            organizationSave.disabled = true;
            organizationStatus.textContent = 'Guardando los cambios…';

            try {
                const response = await fetch(organizationSave.dataset.endpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        Accept: 'application/json',
                    },
                    body: JSON.stringify({
                        sections,
                        featured_article_id: featuredTarget.dataset.articleId || null,
                    }),
                });
                const result = await response.json();

                if (!response.ok) throw new Error(result.message || 'No se pudo guardar la portada.');

                organizationStatus.textContent = result.message;
                organizationStatus.classList.remove('flash-error');
            } catch (error) {
                organizationStatus.textContent = error.message;
                organizationStatus.classList.add('flash-error');
            } finally {
                organizationSave.disabled = false;
            }
        });
    }

    document.querySelectorAll('[data-share-button]').forEach((button) => {
        const feedback = button.parentElement.parentElement.querySelector('[data-share-feedback]');
        button.hidden = !navigator.share && !navigator.clipboard?.writeText;

        button.addEventListener('click', async () => {
            try {
                if (navigator.share) {
                    await navigator.share({
                        title: button.dataset.shareTitle,
                        url: button.dataset.shareUrl,
                    });
                    return;
                }

                await navigator.clipboard.writeText(button.dataset.shareUrl);
                feedback.textContent = 'Enlace copiado. ¡Gracias por compartir!';
            } catch (error) {
                if (error.name !== 'AbortError') {
                    feedback.textContent = 'No se pudo compartir el enlace. Intenta de nuevo.';
                }
            }
        });
    });
});
