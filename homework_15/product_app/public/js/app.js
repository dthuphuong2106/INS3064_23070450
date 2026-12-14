(function ($) {
    'use strict';

    if (!$) {
        return;
    }

    $(function () {
        const $dashboard = $('#product-dashboard');
        const dialog = document.getElementById('product-dialog');
        if (!$dashboard.length || !dialog || typeof dialog.showModal !== 'function') {
            return;
        }

        const $search = $('#search');
        const $category = $('#category');
        const $rows = $('#product-rows');
        const $form = $('#ajax-product-form');
        const $notice = $('#product-notice');
        const $spinner = $('#product-loading');
        const urls = new URLSearchParams(window.location.search);
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let page = Number(urls.get('page')) || 1;
        let request = null;
        let searchTimer;
        let noticeTimer;
        let activeRequests = 0;
        let editing = null;
        let saving = false;

        function ajax(options) {
            activeRequests += 1;
            $spinner.prop('hidden', false);
            return $.ajax({
                dataType: 'json',
                timeout: 12000,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-Token': $dashboard.data('csrf')
                },
                ...options
            }).always(function () {
                activeRequests -= 1;
                $spinner.prop('hidden', activeRequests === 0);
            });
        }

        function notify(message, type = 'success') {
            clearTimeout(noticeTimer);
            $notice.removeClass('success error').addClass(type).text(message).prop('hidden', false);
            if (type === 'success') {
                noticeTimer = setTimeout(() => $notice.prop('hidden', true), 3500);
            }
        }

        function errorMessage(xhr) {
            return xhr.responseJSON?.message || 'Something went wrong. Please try again.';
        }

        function showError(xhr) {
            if (xhr.status === 401) {
                window.location.assign('index.php?route=%2Flogin');
                return;
            }
            notify(errorMessage(xhr), 'error');
        }

        function productRow(product) {
            const $product = $('<div>').addClass('product-cell');
            if (product.image_url) {
                $('<img>').addClass('thumbnail').attr({
                    src: product.image_url, alt: '', width: 54, height: 54
                }).appendTo($product);
            } else {
                $('<span>').addClass('thumbnail placeholder').attr('aria-hidden', 'true')
                    .text('—').appendTo($product);
            }
            $('<a>').attr('href', product.detail_url).text(product.name).appendTo($product);

            const $actions = $('<div>').addClass('actions');
            $('<button>').attr('type', 'button').addClass('secondary').text('Edit')
                .on('click', () => openEditor(product)).appendTo($actions);
            $('<button>').attr('type', 'button').addClass('danger').text('Delete')
                .on('click', function () { deleteProduct(product, $(this)); }).appendTo($actions);

            return $('<tr>').attr('data-product-id', product.id).append(
                $('<td>').append($product),
                $('<td>').text(product.category_name ?? 'Uncategorized'),
                $('<td>').text(Number(product.price).toFixed(2)),
                $('<td>').append($actions)
            );
        }

        function renderPages(current, last) {
            const $pages = $('#product-pages').empty();
            if (last <= 1) {
                return;
            }

            const $nav = $('<nav>').addClass('pagination').attr('aria-label', 'Product pages');
            function pageButton(label, target, enabled) {
                if (enabled) {
                    $('<a>').attr('href', '#product-dashboard').text(label).on('click', function (event) {
                        event.preventDefault();
                        loadProducts(target);
                    }).appendTo($nav);
                } else {
                    $('<span>').text(label).attr('aria-disabled', 'true').appendTo($nav);
                }
            }

            pageButton('Previous', current - 1, current > 1);
            const numbers = new Set([1]);
            for (let number = Math.max(1, current - 2); number <= Math.min(last, current + 2); number += 1) {
                numbers.add(number);
            }
            numbers.add(last);

            let previous = 0;
            for (const number of numbers) {
                if (number > previous + 1) {
                    $('<span>').attr('aria-hidden', 'true').text('…').appendTo($nav);
                }
                if (number === current) {
                    $('<span>').attr('aria-current', 'page').text(number).appendTo($nav);
                } else {
                    pageButton(number, number, true);
                }
                previous = number;
            }
            pageButton('Next', current + 1, current < last);
            $pages.append($nav);
        }

        function loadProducts(target = 1, highlight = null) {
            clearTimeout(searchTimer);
            if (request) {
                request.abort();
            }
            request = ajax({
                url: 'api/products',
                data: {search: $search.val(), category_id: $category.val(), page: target}
            }).done(function (response) {
                const data = response.data;
                if (response.success !== true || !data || !Array.isArray(data.items)) {
                    notify('Something went wrong. Please try again.', 'error');
                    return;
                }

                page = data.page;
                $rows.empty();
                for (const item of data.items) {
                    const $row = productRow(item).appendTo($rows);
                    if (item.id === highlight && !reducedMotion) {
                        $row.hide().fadeIn(220);
                    }
                }
                $('#product-count').text(data.total + ' matching products');
                $('#products-table').prop('hidden', data.items.length === 0);
                $('#products-empty').prop('hidden', data.items.length !== 0);
                renderPages(data.page, data.pages);
            }).fail(function (xhr, status) {
                if (status !== 'abort') {
                    showError(xhr);
                }
            }).always(function () {
                request = null;
            });
        }

        function clearErrors() {
            $('#product-form-message').prop('hidden', true).text('');
            $form.find('[data-error]').prop('hidden', true).text('');
            $form.find('[aria-invalid]').removeAttr('aria-invalid');
        }

        function openEditor(product = null) {
            editing = product;
            $form[0].reset();
            clearErrors();
            $('#product-dialog-title').text(product ? 'Edit product' : 'Add product');
            $('#ajax-name').val(product?.name ?? '');
            $('#ajax-description').val(product?.description ?? '');
            $('#ajax-price').val(product?.price ?? '');
            $('#ajax-category').val(product?.category_id ?? '');
            $('#ajax-image-hint').text(product?.image_url
                ? 'Leave the file field empty to keep the current image.'
                : 'Optional. JPEG, PNG, or GIF, up to 2 MB.');
            dialog.showModal();
        }

        function deleteProduct(product, $button) {
            if (!window.confirm('Delete this product?')) {
                return;
            }
            const $row = $button.closest('tr');
            $button.prop('disabled', true);
            ajax({url: 'api/products/' + product.id, method: 'DELETE'}).done(function (response) {
                if (response.success !== true) {
                    notify('Something went wrong. Please try again.', 'error');
                    return;
                }
                notify(response.message);
                $row.fadeOut(reducedMotion ? 0 : 220, function () {
                    $(this).remove();
                    loadProducts(page);
                });
            }).fail(showError).always(() => $button.prop('disabled', false));
        }

        $search.on('input', function () {
            clearTimeout(searchTimer);
            if (request) {
                request.abort();
            }
            searchTimer = setTimeout(loadProducts, 300);
        });
        $category.on('change', () => loadProducts());
        $('#product-filters').on('submit', function (event) {
            event.preventDefault();
            loadProducts();
        });
        $('#reset-filters').on('click', function (event) {
            event.preventDefault();
            $search.val('');
            $category.val('');
            loadProducts();
        });
        $('#add-product').on('click', function (event) {
            event.preventDefault();
            openEditor();
        });
        $('#close-product-dialog').on('click', () => dialog.close());
        $(dialog).on('cancel', function (event) {
            if (saving) {
                event.preventDefault();
            }
        });

        $form.on('submit', function (event) {
            event.preventDefault();
            if (saving) {
                return;
            }
            clearErrors();
            const adding = editing === null;
            const target = adding ? 'api/products' : 'api/products/' + editing.id;
            saving = true;
            $('#save-product, #close-product-dialog').prop('disabled', true);

            ajax({url: target, method: 'POST', data: new FormData(this),
                processData: false, contentType: false})
                .done(function (response) {
                    if (!response.success || !response.data) {
                        $('#product-form-message').text('Something went wrong. Please try again.').prop('hidden', false);
                        return;
                    }
                    dialog.close();
                    if (adding) {
                        $search.val('');
                        $category.val('');
                    }
                    notify(response.message);
                    loadProducts(adding ? 1 : page, response.data.product?.id);
                }).fail(function (xhr) {
                    if (xhr.status === 401) {
                        showError(xhr);
                        return;
                    }
                    $('#product-form-message').text(errorMessage(xhr)).prop('hidden', false);
                    const errors = xhr.responseJSON?.errors || {};
                    $form.find('[data-error]').each(function () {
                        const field = this.dataset.error;
                        if (typeof errors[field] === 'string') {
                            $(this).text(errors[field]).prop('hidden', false);
                            $form[0].elements.namedItem(field)?.setAttribute('aria-invalid', 'true');
                        }
                    });
                    $form.find('[aria-invalid]').first().trigger('focus');
                }).always(function () {
                    saving = false;
                    $('#save-product, #close-product-dialog').prop('disabled', false);
                });
        });

        ajax({url: 'api/categories'}).done(function (response) {
            if (response.success !== true || !Array.isArray(response.data?.items)) {
                notify('Categories could not be refreshed. Please try again.', 'error');
                return;
            }

            for (const [$select, defaultLabel] of [
                [$category, 'All categories'], [$('#ajax-category'), 'Uncategorized']
            ]) {
                const selected = $select.val();
                $select.empty().append($('<option>').val('').text(defaultLabel));
                for (const item of response.data.items) {
                    $select.append($('<option>').val(item.id).text(item.name));
                }
                $select.val(selected);
                if ($select.val() === null) {
                    $select.val('');
                    if ($select.is($category)) {
                        loadProducts();
                    }
                }
            }
        }).fail(showError);
        loadProducts(page);
    });
}(window.jQuery));
