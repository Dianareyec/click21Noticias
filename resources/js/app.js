import './bootstrap';
import { animate } from 'motion/mini';
import { NiceAlert } from '@josecienty/nice-alert';
import '@josecienty/nice-alert/style.css';

window.NiceAlert = NiceAlert;

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-nice-alert]').forEach((flash) => {
        const icon = flash.dataset.niceAlert || 'info';
        const text = flash.dataset.niceAlertText || flash.textContent?.trim();
        if (!text) return;

        NiceAlert.toast({
            title: flash.dataset.niceAlertTitle || (icon === 'error' ? 'Revisa estos datos' : 'Aviso'),
            text,
            icon,
            duration: icon === 'error' ? 4500 : 3500,
        });
    });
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
                    transform: ['translateY(10px)', 'translateY(0px)'],
                }, {
                    duration: 0.45,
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

    const imageInput = document.querySelector('[data-image-preview-input]');
    const imagePreview = document.querySelector('[data-image-preview]');
    const imagePreviewWrap = document.querySelector('[data-image-preview-wrap]');
    const imageAltInput = document.querySelector('#image_alt');
    let imagePreviewUrl = null;

    imageInput?.addEventListener('change', () => {
        const file = imageInput.files?.[0];
        if (!file || !imagePreview || !imagePreviewWrap) return;

        if (imagePreviewUrl) URL.revokeObjectURL(imagePreviewUrl);
        imagePreviewUrl = URL.createObjectURL(file);
        imagePreview.src = imagePreviewUrl;
        imagePreview.alt = imageAltInput?.value.trim() || file.name;
        imagePreviewWrap.hidden = false;
    });

    window.addEventListener('pagehide', () => {
        if (imagePreviewUrl) URL.revokeObjectURL(imagePreviewUrl);
    });

    document.addEventListener('submit', async (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;

        const submitter = event.submitter instanceof HTMLElement ? event.submitter : null;
        const message = submitter?.dataset.confirm || form.dataset.confirm;
        if (!message) return;

        if (form.dataset.confirmed === 'true') {
            delete form.dataset.confirmed;
            return;
        }

        event.preventDefault();

        const result = await NiceAlert.confirm(
            submitter?.dataset.confirmTitle || form.dataset.confirmTitle || '¿Confirmar acción?',
            message,
            {
                icon: 'warning',
                confirmButtonText: submitter?.dataset.confirmButton || form.dataset.confirmButton || 'Sí, continuar',
                cancelButtonText: 'Cancelar',
            },
        );

        if (result.isConfirmed) {
            form.dataset.confirmed = 'true';
            if (submitter && typeof form.requestSubmit === 'function') {
                form.requestSubmit(submitter);
            } else {
                form.submit();
            }
        }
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
    const featuredCopy = featuredTarget?.querySelector('[data-featured-copy]');
    const featuredImage = featuredTarget?.querySelector('[data-featured-image]');
    const featuredImagePlaceholder = featuredTarget?.querySelector('[data-featured-image-placeholder]');

    if (organizationSave && featuredTarget) {
        let draggedCard = null;
        const dropZones = [...document.querySelectorAll('[data-section-dropzone]')];

        document.addEventListener('dragover', (event) => {
            if (!draggedCard) return;

            const edgeSize = 90;
            const distanceFromTop = event.clientY;
            const distanceFromBottom = window.innerHeight - event.clientY;

            if (distanceFromTop < edgeSize) {
                window.scrollBy(0, -Math.min(18, Math.max(4, Math.ceil((edgeSize - distanceFromTop) / 4))));
            } else if (distanceFromBottom < edgeSize) {
                window.scrollBy(0, Math.min(18, Math.max(4, Math.ceil((edgeSize - distanceFromBottom) / 4))));
            }
        });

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
                featuredTarget.classList.remove('is-drag-over');
                draggedCard = null;
            });
        });

        featuredTarget.addEventListener('dragover', (event) => {
            event.preventDefault();
            event.dataTransfer.dropEffect = 'move';
            featuredTarget.classList.add('is-drag-over');
        });

        featuredTarget.addEventListener('dragleave', (event) => {
            if (!featuredTarget.contains(event.relatedTarget)) {
                featuredTarget.classList.remove('is-drag-over');
            }
        });

        featuredTarget.addEventListener('drop', (event) => {
            event.preventDefault();
            featuredTarget.classList.remove('is-drag-over');

            if (!draggedCard) return;

            const articleId = event.dataTransfer.getData('text/plain') || draggedCard.dataset.articleId;
            selectFeaturedArticle(articleId, draggedCard.dataset.title, draggedCard.dataset.image);
        });

        document.querySelectorAll('[data-assign-article]').forEach((select) => {
            select.addEventListener('change', () => {
                const zone = dropZones.find((item) => item.dataset.sectionId === select.value);
                const card = select.closest('[data-article-card]');

                if (!zone || !card) return;

                moveCardToZone(card, zone, null, card.dataset.articleId);
                select.value = '';
            });
        });

        document.addEventListener('click', (event) => {
            const featureButton = event.target.closest('[data-feature-for]');
            if (featureButton) {
                setFeaturedFromButton(featureButton);
                return;
            }

            const removeButton = event.target.closest('[data-remove-from-section]');
            if (!removeButton) return;

            const card = removeButton.closest('[data-article-card]');
            const zone = card?.closest('[data-section-dropzone]');
            if (!card || !zone) return;

            card.remove();
            updateDropHint(zone);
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
            if (articleId === featuredTarget.dataset.articleId) {
                organizationStatus.textContent = 'La noticia principal aparece arriba y no se repite en una sección.';
                return;
            }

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
                cardToMove.classList.remove('library-card', 'is-dragging');
                cardToMove.querySelector('[data-assign-article]')?.remove();
                const removeButton = document.createElement('button');
                removeButton.className = 'section-remove';
                removeButton.type = 'button';
                removeButton.dataset.removeFromSection = '';
                removeButton.setAttribute('aria-label', `Quitar ${card.dataset.title} de esta sección`);
                removeButton.title = 'Quitar de esta sección';

                const removeIcon = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                removeIcon.setAttribute('width', '15');
                removeIcon.setAttribute('height', '15');
                removeIcon.setAttribute('viewBox', '0 0 24 24');
                removeIcon.setAttribute('fill', 'none');
                removeIcon.setAttribute('stroke', 'currentColor');
                removeIcon.setAttribute('stroke-width', '1.7');
                removeIcon.setAttribute('stroke-linecap', 'round');
                removeIcon.setAttribute('stroke-linejoin', 'round');
                removeIcon.setAttribute('aria-hidden', 'true');

                const firstLine = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                firstLine.setAttribute('d', 'm18 6-12 12');
                const secondLine = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                secondLine.setAttribute('d', 'm6 6 12 12');
                removeIcon.append(firstLine, secondLine);
                removeButton.append(removeIcon);
                cardToMove.append(removeButton);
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

        function selectFeaturedArticle(articleId, articleTitle, articleImage) {
            const sourceCard = document.querySelector(`[data-article-library] [data-article-id="${articleId}"]`);
            const title = articleTitle || sourceCard?.dataset.title || 'Noticia seleccionada';
            const imageUrl = articleImage ?? sourceCard?.dataset.image ?? '';

            featuredTarget.dataset.articleId = articleId;
            if (imageUrl) {
                featuredImage.src = imageUrl;
                featuredImage.hidden = false;
                featuredImagePlaceholder.hidden = true;
            } else {
                featuredImage.removeAttribute('src');
                featuredImage.hidden = true;
                featuredImagePlaceholder.hidden = false;
            }

            const state = document.createElement('span');
            state.className = 'featured-current-state';
            state.textContent = 'PRINCIPAL ACTUAL';
            const heading = document.createElement('strong');
            heading.textContent = title;
            const label = document.createElement('span');
            label.textContent = imageUrl
                ? 'No aparece en ninguna otra sección de la portada.'
                : 'Añade una imagen de portada para completar esta noticia principal.';
            featuredCopy.replaceChildren(state, heading, label);

            document.querySelectorAll('[data-feature-for]').forEach((control) => {
                const selected = control.dataset.featureFor === articleId;
                const controlTitle = control.closest('[data-article-card]')?.dataset.title || 'noticia';
                control.classList.toggle('is-featured', selected);
                control.setAttribute('aria-pressed', String(selected));
                control.disabled = selected;
                control.title = selected ? 'Principal actual' : 'Hacer principal';
                control.setAttribute('aria-label', `${selected ? 'Principal actual' : 'Hacer principal'}: ${controlTitle}`);
            });

            dropZones.forEach((zone) => {
                const assignedArticle = zone.querySelector(`[data-article-id="${articleId}"]`);
                if (assignedArticle) assignedArticle.remove();
                updateDropHint(zone);
            });
        }

        function setFeaturedFromButton(button) {
            const card = button.closest('[data-article-card]');

            selectFeaturedArticle(button.dataset.featureFor, card?.dataset.title, card?.dataset.image);
        }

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
                organizationStatus.classList.remove('is-error');
                NiceAlert.toast({
                    title: 'Portada actualizada',
                    text: result.message,
                    icon: 'success',
                    duration: 3200,
                });
            } catch (error) {
                organizationStatus.textContent = error.message;
                organizationStatus.classList.add('is-error');
                NiceAlert.toast({
                    title: 'No se pudo guardar',
                    text: error.message,
                    icon: 'error',
                    duration: 4200,
                });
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
                NiceAlert.toast({
                    title: 'Enlace copiado',
                    text: '¡Gracias por compartir!',
                    icon: 'success',
                    duration: 2800,
                });
            } catch (error) {
                if (error.name !== 'AbortError') {
                    feedback.textContent = 'No se pudo compartir el enlace. Intenta de nuevo.';
                    NiceAlert.toast({
                        title: 'Error al compartir',
                        text: 'No se pudo compartir el enlace. Intenta de nuevo.',
                        icon: 'error',
                        duration: 3200,
                    });
                }
            }
        });
    });

    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        const field = button.closest('.password-field');
        const input = field?.querySelector('input');
        const showIcon = button.querySelector('[data-password-icon="show"]');
        const hideIcon = button.querySelector('[data-password-icon="hide"]');

        if (!input) return;

        button.addEventListener('click', () => {
            const reveal = input.type === 'password';
            input.type = reveal ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(reveal));
            button.setAttribute('aria-label', reveal ? 'Ocultar contraseña' : 'Mostrar contraseña');
            button.title = reveal ? 'Ocultar contraseña' : 'Mostrar contraseña';
            if (showIcon) showIcon.hidden = reveal;
            if (hideIcon) hideIcon.hidden = !reveal;
        });
    });

    const newsletterPicker = document.querySelector('[data-newsletter-article-picker]');
    if (newsletterPicker) {
        const searchInput = newsletterPicker.querySelector('[data-newsletter-search-input]');
        const listContainer = newsletterPicker.querySelector('[data-newsletter-article-list]');
        const countLabel = newsletterPicker.querySelector('[data-newsletter-selected-count]');
        const selectAllButton = newsletterPicker.querySelector('[data-newsletter-select-all]');
        const endpoint = newsletterPicker.dataset.endpoint;
        const selectedArticles = new Map();
        let searchTimer = null;

        const updateSelectAllState = () => {
            if (!selectAllButton) return;
            const checkboxes = [...listContainer.querySelectorAll('input[type="checkbox"]')];
            selectAllButton.disabled = checkboxes.length === 0;
            const allChecked = checkboxes.length > 0 && checkboxes.every((checkbox) => checkbox.checked);
            selectAllButton.textContent = allChecked ? 'Quitar todas' : 'Seleccionar todas';
        };

        const syncSelectedFromDom = () => {
            listContainer.querySelectorAll('.newsletter-article-item').forEach((item) => {
                const checkbox = item.querySelector('input[type="checkbox"]');
                if (!checkbox) return;
                const id = String(checkbox.value);
                if (checkbox.checked) {
                    selectedArticles.set(id, {
                        id: Number(id),
                        title: item.querySelector('strong')?.textContent || '',
                        meta: item.querySelector('small')?.textContent || '',
                    });
                } else {
                    selectedArticles.delete(id);
                }
            });

            if (countLabel) {
                const count = selectedArticles.size;
                countLabel.textContent = `${count} ${count === 1 ? 'seleccionada' : 'seleccionadas'}`;
            }

            updateSelectAllState();
        };

        selectAllButton?.addEventListener('click', () => {
            const checkboxes = [...listContainer.querySelectorAll('input[type="checkbox"]')];
            if (checkboxes.length === 0) return;

            const shouldSelect = checkboxes.some((checkbox) => !checkbox.checked);
            checkboxes.forEach((checkbox) => {
                checkbox.checked = shouldSelect;
            });
            syncSelectedFromDom();
        });

        const createArticleRow = (article, checked) => {
            const label = document.createElement('label');
            label.className = 'checkbox-label newsletter-article-item';
            label.dataset.articleId = String(article.id);

            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.name = 'article_ids[]';
            checkbox.value = String(article.id);
            checkbox.checked = checked;

            const wrapper = document.createElement('span');
            const title = document.createElement('strong');
            title.textContent = article.title;
            const meta = document.createElement('small');
            meta.textContent = article.meta || `${article.category || 'General'}${article.published_at ? ` · ${article.published_at}` : ''}`;

            wrapper.append(title, meta);
            label.append(checkbox, wrapper);
            return label;
        };

        listContainer.addEventListener('change', (event) => {
            if (event.target.matches('input[type="checkbox"]')) {
                syncSelectedFromDom();
            }
        });

        syncSelectedFromDom();

        searchInput?.addEventListener('input', () => {
            window.clearTimeout(searchTimer);
            searchTimer = window.setTimeout(async () => {
                try {
                    const url = new URL(endpoint, window.location.origin);
                    url.searchParams.set('q', searchInput.value.trim());

                    const response = await fetch(url.toString(), {
                        headers: { Accept: 'application/json' },
                    });
                    if (!response.ok) return;

                    const data = await response.json();
                    const fetched = Array.isArray(data.articles) ? data.articles : [];
                    const fetchedIds = new Set(fetched.map((item) => String(item.id)));
                    const rows = [];

                    selectedArticles.forEach((article, id) => {
                        if (!fetchedIds.has(id)) {
                            rows.push(createArticleRow(article, true));
                        }
                    });

                    fetched.forEach((article) => {
                        rows.push(createArticleRow(article, selectedArticles.has(String(article.id))));
                    });

                    if (rows.length === 0) {
                        const empty = document.createElement('p');
                        empty.className = 'field-hint';
                        empty.textContent = 'No se encontraron noticias con ese título.';
                        listContainer.replaceChildren(empty);
                    } else {
                        listContainer.replaceChildren(...rows);
                    }
                    updateSelectAllState();
                } catch {
                    // Ignore transient network errors during live search.
                }
            }, 220);
        });
    }

    const liveClock = document.querySelector('[data-live-clock]');
    if (liveClock) {
        const formatClock = () => {
            const now = new Date();
            liveClock.textContent = now.toLocaleTimeString('es-MX', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false,
            });
            liveClock.setAttribute('datetime', now.toISOString());
        };
        formatClock();
        window.setInterval(formatClock, 1000);
    }

    const paperToggle = document.querySelector('[data-paper-menu-toggle]');
    const paperMenu = document.querySelector('[data-paper-menu]');
    const paperLabel = document.querySelector('[data-paper-menu-label]');

    if (paperToggle && paperMenu) {
        let closeTimer = null;

        const openPaperMenu = () => {
            window.clearTimeout(closeTimer);
            paperMenu.hidden = false;
            paperMenu.classList.remove('is-closing');
            void paperMenu.offsetHeight;
            requestAnimationFrame(() => {
                paperMenu.classList.add('is-open');
            });
            paperToggle.classList.add('is-open');
            paperToggle.setAttribute('aria-expanded', 'true');
            paperToggle.setAttribute('aria-label', 'Cerrar menú de secciones');
            if (paperLabel) paperLabel.textContent = 'CERRAR';
        };

        const closePaperMenu = () => {
            if (paperMenu.hidden) return;
            paperMenu.classList.remove('is-open');
            paperMenu.classList.add('is-closing');
            paperToggle.classList.remove('is-open');
            paperToggle.setAttribute('aria-expanded', 'false');
            paperToggle.setAttribute('aria-label', 'Abrir menú de secciones');
            if (paperLabel) paperLabel.textContent = 'MENÚ';
            closeTimer = window.setTimeout(() => {
                paperMenu.hidden = true;
                paperMenu.classList.remove('is-closing');
            }, 480);
        };

        paperToggle.addEventListener('click', () => {
            if (paperToggle.getAttribute('aria-expanded') === 'true') {
                closePaperMenu();
            } else {
                openPaperMenu();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && paperToggle.getAttribute('aria-expanded') === 'true') {
                closePaperMenu();
                paperToggle.focus();
            }
        });

        document.addEventListener('click', (event) => {
            if (
                paperToggle.getAttribute('aria-expanded') === 'true'
                && !paperMenu.contains(event.target)
                && !paperToggle.contains(event.target)
            ) {
                closePaperMenu();
            }
        });
    }

    const penTotop = document.querySelector('[data-pen-totop]');
    if (penTotop) {
        const togglePenVisibility = () => {
            const visible = window.scrollY > 300;
            if (visible) {
                penTotop.hidden = false;
                requestAnimationFrame(() => penTotop.classList.add('is-visible'));
            } else {
                penTotop.classList.remove('is-visible');
                window.setTimeout(() => {
                    if (window.scrollY <= 300) penTotop.hidden = true;
                }, 240);
            }
        };

        window.addEventListener('scroll', togglePenVisibility, { passive: true });
        togglePenVisibility();

        penTotop.addEventListener('click', () => {
            penTotop.classList.add('is-launching');
            window.scrollTo({ top: 0, behavior: 'smooth' });
            window.setTimeout(() => penTotop.classList.remove('is-launching'), 550);
        });
    }

    const cookieBanner = document.querySelector('[data-cookie-banner]');
    const cookieAccept = document.querySelector('[data-cookie-accept]');
    if (cookieBanner && cookieAccept) {
        const storageKey = 'click21_cookie_consent';
        let accepted = false;
        try {
            accepted = window.localStorage.getItem(storageKey) === '1';
        } catch {
            accepted = false;
        }

        if (!accepted) {
            cookieBanner.hidden = false;
            requestAnimationFrame(() => cookieBanner.classList.add('is-visible'));
        }

        cookieAccept.addEventListener('click', () => {
            try {
                window.localStorage.setItem(storageKey, '1');
            } catch {
                // Ignore storage restrictions.
            }
            cookieBanner.classList.remove('is-visible');
            window.setTimeout(() => {
                cookieBanner.hidden = true;
            }, 260);
        });
    }

    document.querySelectorAll('.search-form').forEach((form) => {
        const input = form.querySelector('input[type="search"]');
        const clearBtn = form.querySelector('[data-search-clear]');
        if (!input || !clearBtn) return;

        const syncClear = () => {
            clearBtn.hidden = input.value.length === 0;
        };

        syncClear();
        input.addEventListener('input', syncClear);
        clearBtn.addEventListener('click', () => {
            input.value = '';
            syncClear();
            input.focus();
        });
    });

    const videoSourcePicker = document.querySelector('[data-video-source-picker]');
    if (videoSourcePicker) {
        const select = videoSourcePicker.querySelector('[data-video-source-select]');
        const panels = videoSourcePicker.querySelectorAll('[data-video-panel]');
        const syncVideoPanels = () => {
            const value = select?.value || '';
            panels.forEach((panel) => {
                panel.hidden = panel.dataset.videoPanel !== value;
            });
        };
        syncVideoPanels();
        select?.addEventListener('change', syncVideoPanels);
    }
});
