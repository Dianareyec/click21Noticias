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
    const imageDropzone = document.querySelector('[data-image-dropzone]');
    const imagePreview = document.querySelector('[data-image-preview]');
    const imagePreviewWrap = document.querySelector('[data-image-preview-wrap]');
    const imageAltInput = document.querySelector('#image_alt');
    let imagePreviewUrl = null;

    const applyImageFile = (file, fromPaste = false) => {
        if (!file || !file.type.startsWith('image/')) return;

        if (typeof DataTransfer !== 'undefined' && imageInput) {
            const dt = new DataTransfer();
            const extension = (file.type.split('/')[1] || 'png').replace('jpeg', 'jpg');
            const normalizedFile = file.name && file.name !== 'image.png'
                ? file
                : new File([file], `captura-${Date.now()}.${extension}`, { type: file.type });
            dt.items.add(normalizedFile);
            imageInput.files = dt.files;
        }

        if (imagePreview && imagePreviewWrap) {
            if (imagePreviewUrl) URL.revokeObjectURL(imagePreviewUrl);
            imagePreviewUrl = URL.createObjectURL(file);
            imagePreview.src = imagePreviewUrl;
            imagePreview.alt = imageAltInput?.value.trim() || file.name || 'Vista previa de imagen';
            imagePreviewWrap.hidden = false;
        }

        if (fromPaste) {
            NiceAlert.toast({
                title: 'Imagen pegada',
                text: 'Se cargó desde el portapapeles.',
                icon: 'success',
                duration: 2400,
            });
        }
    };

    imageInput?.addEventListener('change', () => {
        const file = imageInput.files?.[0];
        if (!file) return;
        applyImageFile(file, false);
    });

    if (imageInput && imageDropzone) {
        const extractImageFromTransfer = (dataTransfer) => {
            if (!dataTransfer) return null;
            if (dataTransfer.items) {
                for (const item of dataTransfer.items) {
                    if (item.kind === 'file' && item.type.startsWith('image/')) {
                        return item.getAsFile();
                    }
                }
            }
            if (dataTransfer.files) {
                for (const file of dataTransfer.files) {
                    if (file.type.startsWith('image/')) return file;
                }
            }
            return null;
        };

        document.addEventListener('paste', (event) => {
            const target = event.target;
            if (target instanceof HTMLElement && target.closest('.tox-tinymce, textarea, input[type="text"], input[type="url"], input[type="email"], input[type="search"]')) {
                return;
            }
            const file = extractImageFromTransfer(event.clipboardData);
            if (!file) return;
            event.preventDefault();
            applyImageFile(file, true);
        });

        imageDropzone.addEventListener('paste', (event) => {
            const file = extractImageFromTransfer(event.clipboardData);
            if (!file) return;
            event.preventDefault();
            event.stopPropagation();
            applyImageFile(file, true);
        });

        imageDropzone.addEventListener('dragover', (event) => {
            event.preventDefault();
            imageDropzone.classList.add('is-drag-over');
        });

        imageDropzone.addEventListener('dragleave', (event) => {
            if (!imageDropzone.contains(event.relatedTarget)) {
                imageDropzone.classList.remove('is-drag-over');
            }
        });

        imageDropzone.addEventListener('drop', (event) => {
            event.preventDefault();
            imageDropzone.classList.remove('is-drag-over');
            const file = extractImageFromTransfer(event.dataTransfer);
            if (file) applyImageFile(file, true);
        });
    }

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
            plugins: 'lists link image table code wordcount fullscreen',
            toolbar: 'blocks | bold italic underline | bullist numlist blockquote | link image table | undo redo | code fullscreen',
            paste_data_images: true,
            automatic_uploads: true,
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

    const bodyWrap = document.querySelector('[data-body-wrap]');
    const expandEditorBtn = document.querySelector('[data-expand-editor]');
    if (bodyWrap && expandEditorBtn) {
        const openIcon = expandEditorBtn.querySelector('[data-expand-icon="open"]');
        const closeIcon = expandEditorBtn.querySelector('[data-expand-icon="close"]');
        const expandLabel = expandEditorBtn.querySelector('[data-expand-label]');

        const setExpanded = (expanded) => {
            bodyWrap.classList.toggle('is-fullscreen', expanded);
            document.body.classList.toggle('has-expanded-editor', expanded);
            expandEditorBtn.setAttribute('aria-expanded', String(expanded));
            expandEditorBtn.setAttribute('aria-label', expanded ? 'Salir de pantalla completa' : 'Expandir editor a pantalla completa');
            if (openIcon) openIcon.hidden = expanded;
            if (closeIcon) closeIcon.hidden = !expanded;
            if (expandLabel) expandLabel.textContent = expanded ? 'Salir de pantalla completa' : 'Expandir a pantalla completa';
        };

        expandEditorBtn.addEventListener('click', () => {
            setExpanded(!bodyWrap.classList.contains('is-fullscreen'));
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && bodyWrap.classList.contains('is-fullscreen')) {
                setExpanded(false);
            }
        });
    }

    const organizationSave = document.querySelector('[data-save-organization]');
    const organizationStatus = document.querySelector('[data-organization-status]');
    const featuredTarget = document.querySelector('[data-featured-target]');
    const featuredCopy = featuredTarget?.querySelector('[data-featured-copy]');
    const featuredImage = featuredTarget?.querySelector('[data-featured-image]');
    const featuredImagePlaceholder = featuredTarget?.querySelector('[data-featured-image-placeholder]');

    if (organizationSave && featuredTarget) {
        const dropZones = [...document.querySelectorAll('[data-section-dropzone]')];
        const libraryList = document.querySelector('[data-article-library]');

        let dragState = null;
        let autoScrollRaf = null;

        const stopAutoScroll = () => {
            if (autoScrollRaf) {
                cancelAnimationFrame(autoScrollRaf);
                autoScrollRaf = null;
            }
        };

        const runAutoScroll = () => {
            if (!dragState || !dragState.active) {
                autoScrollRaf = null;
                return;
            }

            const edge = 96;
            const y = dragState.lastY;
            const vh = window.innerHeight;

            if (y < edge) {
                window.scrollBy(0, -Math.min(18, Math.max(4, Math.ceil((edge - y) / 5))));
            } else if (y > vh - edge) {
                window.scrollBy(0, Math.min(18, Math.max(4, Math.ceil((y - (vh - edge)) / 5))));
            }

            if (libraryList) {
                const rect = libraryList.getBoundingClientRect();
                if (dragState.lastX >= rect.left && dragState.lastX <= rect.right) {
                    if (y >= rect.top && y < rect.top + 48) {
                        libraryList.scrollTop -= 8;
                    } else if (y <= rect.bottom && y > rect.bottom - 48) {
                        libraryList.scrollTop += 8;
                    }
                }
            }

            updateDropHighlight(dragState.lastX, dragState.lastY);
            autoScrollRaf = requestAnimationFrame(runAutoScroll);
        };

        const clearDropHighlights = () => {
            featuredTarget.classList.remove('is-drag-over');
            dropZones.forEach((zone) => zone.classList.remove('is-drag-over'));
        };

        const updateDropHighlight = (clientX, clientY) => {
            clearDropHighlights();
            const hit = document.elementFromPoint(clientX, clientY);
            if (!hit) return null;

            const featuredHit = hit.closest('[data-featured-dropzone]');
            if (featuredHit) {
                featuredTarget.classList.add('is-drag-over');
                return { type: 'featured', element: featuredHit };
            }

            const zoneHit = hit.closest('[data-section-dropzone]');
            if (zoneHit) {
                zoneHit.classList.add('is-drag-over');
                const targetCard = hit.closest('[data-article-card]');
                return { type: 'section', zone: zoneHit, targetCard };
            }

            return null;
        };

        const activateDrag = () => {
            if (!dragState || dragState.active) return;
            dragState.active = true;
            const { card, startX, startY } = dragState;
            const rect = card.getBoundingClientRect();

            const ghost = card.cloneNode(true);
            ghost.classList.add('drag-ghost');
            ghost.style.width = `${rect.width}px`;
            ghost.style.left = `${rect.left}px`;
            ghost.style.top = `${rect.top}px`;
            document.body.append(ghost);

            dragState.ghost = ghost;
            dragState.offsetX = startX - rect.left;
            dragState.offsetY = startY - rect.top;

            card.classList.add('is-dragging');
            document.body.classList.add('is-dragging-card');

            if (navigator.vibrate) {
                try { navigator.vibrate(15); } catch {}
            }

            autoScrollRaf = requestAnimationFrame(runAutoScroll);
        };

        const finishDrag = (commit) => {
            if (!dragState) return;
            window.clearTimeout(dragState.pressTimer);
            stopAutoScroll();

            const { active, card, ghost, lastX, lastY } = dragState;
            dragState = null;

            card.classList.remove('is-dragging');
            document.body.classList.remove('is-dragging-card');
            ghost?.remove();

            if (active && commit) {
                const target = updateDropHighlight(lastX, lastY);
                const isBanner = card.dataset.itemType === 'banner';

                if (target?.type === 'featured') {
                    if (isBanner) {
                        NiceAlert.toast({
                            title: 'Espacio exclusivo para noticias',
                            text: 'Los banners publicitarios solo se acomodan dentro de las secciones.',
                            icon: 'info',
                            duration: 3000,
                        });
                    } else {
                        selectFeaturedArticle(card.dataset.articleId, card.dataset.title, card.dataset.image);
                    }
                } else if (target?.type === 'section') {
                    moveCardToZone(card, target.zone, target.targetCard, card.dataset.articleId);
                }
            }

            clearDropHighlights();
        };

        document.addEventListener('pointerdown', (event) => {
            if (event.target.closest('button, a, input, select, textarea')) return;

            const card = event.target.closest('[data-article-card]');
            if (!card) return;

            const isMouse = event.pointerType === 'mouse';
            if (isMouse && event.button !== 0) return;

            const onHandle = Boolean(event.target.closest('[data-drag-handle]'));
            if (!isMouse && onHandle) {
                event.preventDefault();
            }

            dragState = {
                card,
                pointerId: event.pointerId,
                isMouse,
                onHandle,
                active: false,
                startX: event.clientX,
                startY: event.clientY,
                lastX: event.clientX,
                lastY: event.clientY,
                ghost: null,
                offsetX: 0,
                offsetY: 0,
                pressTimer: null,
            };

            if (!isMouse && !onHandle) {
                dragState.pressTimer = window.setTimeout(() => {
                    activateDrag();
                }, 180);
            }
        });

        document.addEventListener('pointermove', (event) => {
            if (!dragState || event.pointerId !== dragState.pointerId) return;

            dragState.lastX = event.clientX;
            dragState.lastY = event.clientY;

            const dist = Math.hypot(event.clientX - dragState.startX, event.clientY - dragState.startY);

            if (!dragState.active) {
                if (dragState.isMouse || dragState.onHandle) {
                    if (dist > 5) activateDrag();
                } else if (dist > 10) {
                    finishDrag(false);
                    return;
                }
            }

            if (dragState.active && dragState.ghost) {
                event.preventDefault();
                dragState.ghost.style.left = `${event.clientX - dragState.offsetX}px`;
                dragState.ghost.style.top = `${event.clientY - dragState.offsetY}px`;
                updateDropHighlight(event.clientX, event.clientY);
            }
        }, { passive: false });

        document.addEventListener('pointerup', (event) => {
            if (!dragState || event.pointerId !== dragState.pointerId) return;
            finishDrag(true);
        });

        document.addEventListener('pointercancel', (event) => {
            if (!dragState || event.pointerId !== dragState.pointerId) return;
            finishDrag(false);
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

        function moveCardToZone(card, zone, targetCard = null, articleId = card.dataset.articleId) {
            const isBanner = card.dataset.itemType === 'banner';

            if (!isBanner && String(articleId) === String(featuredTarget.dataset.articleId)) {
                organizationStatus.textContent = 'La noticia principal aparece arriba y no se repite en una sección.';
                NiceAlert.toast({
                    title: 'Noticia principal',
                    text: 'La noticia principal aparece arriba y no se repite en una sección.',
                    icon: 'info',
                    duration: 3000,
                });
                return;
            }

            const fromLibrary = Boolean(card.closest('[data-article-library]'));
            const cardToMove = fromLibrary ? card.cloneNode(true) : card;

            if (!isBanner) {
                document.querySelectorAll(`[data-section-dropzone] [data-article-id="${articleId}"]`).forEach((existingCard) => {
                    if (existingCard !== cardToMove) existingCard.remove();
                });
            }

            if (targetCard && targetCard !== cardToMove && targetCard.parentElement === zone) {
                zone.insertBefore(cardToMove, targetCard);
            } else {
                zone.append(cardToMove);
            }

            if (fromLibrary) {
                cardToMove.classList.remove('library-card', 'is-dragging');
                const actionsWrap = cardToMove.querySelector('.organize-card-actions') || cardToMove;
                if (!actionsWrap.querySelector('[data-remove-from-section]')) {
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
                    actionsWrap.append(removeButton);
                }
            }

            dropZones.forEach(updateDropHint);
        }

        function updateDropHint(zone) {
            const hint = zone.querySelector('[data-drop-hint]');
            if (hint) hint.hidden = Boolean(zone.querySelector('[data-article-card]'));

            const count = zone.querySelectorAll('[data-article-card]').length;
            const countLabel = document.querySelector(`[data-section-count="${zone.dataset.sectionId}"]`);
            if (countLabel) countLabel.textContent = `${count} ${count === 1 ? 'elemento' : 'elementos'}`;
        }

        function selectFeaturedArticle(articleId, articleTitle, articleImage) {
            const cleanId = String(articleId || '').trim();
            if (!/^\d+$/.test(cleanId)) return;

            const sourceCard = document.querySelector(`[data-article-library] [data-article-id="${cleanId}"]`);
            const title = articleTitle || sourceCard?.dataset.title || 'Noticia seleccionada';
            const imageUrl = articleImage ?? sourceCard?.dataset.image ?? '';

            featuredTarget.dataset.articleId = cleanId;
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
                const selected = control.dataset.featureFor === cleanId;
                const controlTitle = control.closest('[data-article-card]')?.dataset.title || 'noticia';
                control.classList.toggle('is-featured', selected);
                control.setAttribute('aria-pressed', String(selected));
                control.disabled = selected;
                control.title = selected ? 'Principal actual' : 'Hacer principal';
                control.setAttribute('aria-label', `${selected ? 'Principal actual' : 'Hacer principal'}: ${controlTitle}`);
            });

            dropZones.forEach((zone) => {
                const assignedArticle = zone.querySelector(`[data-article-id="${cleanId}"]`);
                if (assignedArticle) assignedArticle.remove();
                updateDropHint(zone);
            });
        }

        function setFeaturedFromButton(button) {
            const card = button.closest('[data-article-card]');
            selectFeaturedArticle(button.dataset.featureFor, card?.dataset.title, card?.dataset.image);
        }

        organizationSave.addEventListener('click', async () => {
            const rawFeaturedId = featuredTarget.dataset.articleId;
            const parsedFeaturedId = rawFeaturedId && /^\d+$/.test(rawFeaturedId) ? Number(rawFeaturedId) : null;

            const sections = dropZones.map((zone) => {
                const sectionId = Number(zone.dataset.sectionId);
                const gridInput = document.querySelector(`[data-section-grid="${sectionId}"]:checked`);
                const cards = [...zone.querySelectorAll('[data-article-card]')];

                const items = [];
                const articles = [];

                cards.forEach((card) => {
                    if (card.dataset.itemType === 'banner') {
                        const bannerId = Number(card.dataset.bannerId);
                        if (!Number.isNaN(bannerId)) {
                            items.push({ type: 'banner', id: bannerId });
                        }
                        return;
                    }

                    const articleId = Number(card.dataset.articleId);
                    if (!Number.isNaN(articleId) && articleId !== parsedFeaturedId) {
                        articles.push(articleId);
                        items.push({ type: 'article', id: articleId });
                    }
                });

                return {
                    id: sectionId,
                    grid_type: gridInput?.value || 'standard',
                    articles,
                    items,
                };
            });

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
                        featured_article_id: parsedFeaturedId,
                    }),
                });
                const result = await response.json();

                if (!response.ok) {
                    const firstError = result?.errors ? Object.values(result.errors).flat()[0] : null;
                    throw new Error(firstError || result.message || 'No se pudo guardar la portada.');
                }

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
    const liveDateFull = document.querySelector('[data-live-date-full]');
    const liveDateShort = document.querySelector('[data-live-date-short]');
    if (liveClock || liveDateFull || liveDateShort) {
        const formatClock = () => {
            const now = new Date();
            if (liveClock) {
                liveClock.textContent = now.toLocaleTimeString('es-MX', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false,
                });
                liveClock.setAttribute('datetime', now.toISOString());
            }
            if (liveDateFull) {
                liveDateFull.textContent = now.toLocaleDateString('es-MX', {
                    weekday: 'long',
                    day: '2-digit',
                    month: 'long',
                    year: 'numeric',
                });
            }
            if (liveDateShort) {
                liveDateShort.textContent = now
                    .toLocaleDateString('es-MX', {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric',
                    })
                    .replace(/\./g, '');
            }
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

    const adminShell = document.querySelector('[data-admin-shell]');
    const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
    if (adminShell && sidebarToggle) {
        const storageKey = 'click21_admin_sidebar_collapsed';
        const applyState = (collapsed) => {
            adminShell.classList.toggle('is-sidebar-collapsed', collapsed);
            sidebarToggle.setAttribute('aria-expanded', String(!collapsed));
            sidebarToggle.setAttribute('aria-label', collapsed ? 'Expandir menú' : 'Colapsar menú');
            sidebarToggle.title = collapsed ? 'Expandir menú' : 'Colapsar menú';
        };

        try {
            applyState(window.localStorage.getItem(storageKey) === '1');
        } catch {
            applyState(false);
        }

        sidebarToggle.addEventListener('click', () => {
            const nextCollapsed = !adminShell.classList.contains('is-sidebar-collapsed');
            applyState(nextCollapsed);
            try {
                window.localStorage.setItem(storageKey, nextCollapsed ? '1' : '0');
            } catch {
                // Ignore storage restrictions.
            }
        });
    }

    const placementSelect = document.querySelector('[data-banner-placement-select]');
    const sectionWrap = document.querySelector('[data-banner-section-wrap]');
    if (placementSelect && sectionWrap) {
        const syncSectionWrap = () => {
            sectionWrap.hidden = placementSelect.value === 'full_width';
        };
        syncSectionWrap();
        placementSelect.addEventListener('change', syncSectionWrap);
    }

    const noExpirationToggle = document.querySelector('[data-no-expiration-toggle]');
    const expirationWrap = document.querySelector('[data-expiration-input-wrap]');
    if (noExpirationToggle && expirationWrap) {
        const expirationInput = expirationWrap.querySelector('input');
        const syncExpirationWrap = () => {
            const unlimited = noExpirationToggle.checked;
            expirationWrap.hidden = unlimited;
            if (unlimited && expirationInput) {
                expirationInput.value = '';
            }
        };
        syncExpirationWrap();
        noExpirationToggle.addEventListener('change', syncExpirationWrap);
    }

    const saveBannerGridBtn = document.querySelector('[data-save-banner-grid]');
    const schematicZones = [...document.querySelectorAll('[data-banner-schematic-zone]')];
    if (saveBannerGridBtn && schematicZones.length > 0) {
        let sDrag = null;
        let sRaf = null;

        const stopSRaf = () => {
            if (sRaf) {
                cancelAnimationFrame(sRaf);
                sRaf = null;
            }
        };

        const clearSchematicHighlights = () => {
            schematicZones.forEach((zone) => zone.classList.remove('is-drag-over'));
        };

        const placeTileAtPoint = (clientX, clientY) => {
            if (!sDrag || !sDrag.active) return;

            const hit = document.elementFromPoint(clientX, clientY);
            if (!hit) return;

            const zone = hit.closest('[data-banner-schematic-zone]');
            clearSchematicHighlights();
            if (!zone) return;

            zone.classList.add('is-drag-over');
            const hint = zone.querySelector('.drop-hint');
            if (hint) hint.hidden = true;

            const hoveredTile = hit.closest('[data-schematic-item]');
            if (hoveredTile && hoveredTile !== sDrag.tile && hoveredTile.parentElement === zone) {
                const rect = hoveredTile.getBoundingClientRect();
                const after = (clientY - rect.top) > rect.height * 0.55 || (clientX - rect.left) > rect.width * 0.6;
                if (after) {
                    zone.insertBefore(sDrag.tile, hoveredTile.nextSibling);
                } else {
                    zone.insertBefore(sDrag.tile, hoveredTile);
                }
            } else if (!hoveredTile && sDrag.tile.parentElement !== zone) {
                zone.append(sDrag.tile);
            }
        };

        const runSRaf = () => {
            if (!sDrag || !sDrag.active) {
                sRaf = null;
                return;
            }
            const edge = 96;
            const y = sDrag.lastY;
            const vh = window.innerHeight;
            if (y < edge) {
                window.scrollBy(0, -Math.min(18, Math.max(4, Math.ceil((edge - y) / 5))));
            } else if (y > vh - edge) {
                window.scrollBy(0, Math.min(18, Math.max(4, Math.ceil((y - (vh - edge)) / 5))));
            }
            placeTileAtPoint(sDrag.lastX, sDrag.lastY);
            sRaf = requestAnimationFrame(runSRaf);
        };

        const activateSchematicDrag = () => {
            if (!sDrag || sDrag.active) return;
            sDrag.active = true;
            const { tile, startX, startY } = sDrag;
            const rect = tile.getBoundingClientRect();

            sDrag.offsetX = startX - rect.left;
            sDrag.offsetY = startY - rect.top;

            const ghost = tile.cloneNode(true);
            ghost.classList.add('drag-ghost', 'schematic-ghost');
            ghost.style.width = `${rect.width}px`;
            ghost.style.height = `${rect.height}px`;
            ghost.style.left = `${rect.left}px`;
            ghost.style.top = `${rect.top}px`;
            document.body.append(ghost);

            sDrag.ghost = ghost;
            tile.classList.add('is-dragging');
            document.body.classList.add('is-dragging-card');

            if (navigator.vibrate) {
                try { navigator.vibrate(15); } catch {}
            }

            sRaf = requestAnimationFrame(runSRaf);
        };

        const finishSchematicDrag = () => {
            if (!sDrag) return;
            window.clearTimeout(sDrag.pressTimer);
            stopSRaf();

            const { tile, ghost } = sDrag;
            sDrag = null;

            tile.classList.remove('is-dragging');
            document.body.classList.remove('is-dragging-card');
            ghost?.remove();
            clearSchematicHighlights();
        };

        document.addEventListener('pointerdown', (event) => {
            if (event.target.closest('button, a, input, select, textarea')) return;
            const tile = event.target.closest('[data-schematic-item]');
            if (!tile) return;

            const isMouse = event.pointerType === 'mouse';
            if (isMouse && event.button !== 0) return;

            const onHandle = Boolean(event.target.closest('[data-schematic-handle]'));
            if (!isMouse && onHandle) event.preventDefault();

            sDrag = {
                tile,
                pointerId: event.pointerId,
                isMouse,
                onHandle,
                active: false,
                startX: event.clientX,
                startY: event.clientY,
                lastX: event.clientX,
                lastY: event.clientY,
                offsetX: 0,
                offsetY: 0,
                ghost: null,
                pressTimer: null,
            };

            if (!isMouse && !onHandle) {
                sDrag.pressTimer = window.setTimeout(activateSchematicDrag, 180);
            }
        });

        window.addEventListener('pointermove', (event) => {
            if (!sDrag || event.pointerId !== sDrag.pointerId) return;
            sDrag.lastX = event.clientX;
            sDrag.lastY = event.clientY;
            const dist = Math.hypot(event.clientX - sDrag.startX, event.clientY - sDrag.startY);

            if (!sDrag.active) {
                if (sDrag.isMouse || sDrag.onHandle) {
                    if (dist > 5) activateSchematicDrag();
                } else if (dist > 10) {
                    finishSchematicDrag();
                    return;
                }
            }

            if (sDrag.active && sDrag.ghost) {
                event.preventDefault();
                sDrag.ghost.style.left = `${event.clientX - sDrag.offsetX}px`;
                sDrag.ghost.style.top = `${event.clientY - sDrag.offsetY}px`;
                placeTileAtPoint(event.clientX, event.clientY);
            }
        }, { passive: false });

        window.addEventListener('pointerup', (event) => {
            if (!sDrag || event.pointerId !== sDrag.pointerId) return;
            finishSchematicDrag();
        });

        window.addEventListener('pointercancel', (event) => {
            if (!sDrag || event.pointerId !== sDrag.pointerId) return;
            finishSchematicDrag();
        });

        window.addEventListener('blur', finishSchematicDrag);
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') finishSchematicDrag();
        });

        saveBannerGridBtn.addEventListener('click', async () => {
            const sections = schematicZones.map((zone) => ({
                id: Number(zone.dataset.sectionId),
                items: [...zone.querySelectorAll('[data-schematic-item]')].map((item) => ({
                    type: item.dataset.itemType,
                    id: Number(item.dataset.itemId),
                })),
            }));

            saveBannerGridBtn.disabled = true;
            try {
                const response = await fetch(saveBannerGridBtn.dataset.endpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        Accept: 'application/json',
                    },
                    body: JSON.stringify({ sections }),
                });
                const result = await response.json();
                if (!response.ok) throw new Error(result?.message || 'No se pudieron guardar las posiciones.');
                NiceAlert.toast({ title: 'Posiciones guardadas', text: result.message, icon: 'success', duration: 3000 });
            } catch (error) {
                NiceAlert.toast({ title: 'No se pudo guardar', text: error.message, icon: 'error', duration: 4000 });
            } finally {
                saveBannerGridBtn.disabled = false;
            }
        });
    }

    const filmCountdown = document.querySelector('[data-film-countdown]');
    const reportajesStage = document.querySelector('[data-reportajes-stage]');
    if (filmCountdown && reportajesStage) {
        const numberEl = filmCountdown.querySelector('[data-film-number]');
        const statusEl = filmCountdown.querySelector('[data-film-status]');
        const skipBtn = filmCountdown.querySelector('[data-film-skip]');
        const sweepEl = filmCountdown.querySelector('[data-film-sweep]');
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        let finished = false;
        let beatTimer = null;

        const revealStage = () => {
            if (finished) return;
            finished = true;
            window.clearTimeout(beatTimer);
            filmCountdown.classList.add('is-done');
            reportajesStage.classList.add('is-ready');
            window.setTimeout(() => {
                filmCountdown.hidden = true;
            }, 420);
        };

        if (reducedMotion) {
            revealStage();
        } else {
            const steps = [
                { value: '3', label: 'Preparando cámaras y señal…' },
                { value: '2', label: 'Sincronizando audio y video…' },
                { value: '1', label: '¡Al aire en Click 21!' },
            ];
            let index = 0;

            const runBeat = () => {
                if (finished) return;
                if (index >= steps.length) {
                    revealStage();
                    return;
                }

                const step = steps[index];
                if (numberEl) {
                    numberEl.textContent = step.value;
                    numberEl.classList.remove('is-popping');
                    void numberEl.offsetWidth;
                    numberEl.classList.add('is-popping');
                }
                if (sweepEl) {
                    sweepEl.classList.remove('is-sweeping');
                    void sweepEl.offsetWidth;
                    sweepEl.classList.add('is-sweeping');
                }
                if (statusEl) statusEl.textContent = step.label;

                index++;
                beatTimer = window.setTimeout(runBeat, 650);
            };

            runBeat();
        }

        skipBtn?.addEventListener('click', revealStage);
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !finished) revealStage();
        });
    }
});
