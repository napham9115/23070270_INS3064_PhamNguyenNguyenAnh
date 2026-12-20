(function ($) {
    'use strict';

    const apiProducts = 'index.php?route=/api/products';
    let searchTimer;

    $.ajaxSetup({
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).ajaxStart(function () {
        $('#ajax-loading').addClass('is-visible').attr('aria-hidden', 'false');
    }).ajaxStop(function () {
        $('#ajax-loading').removeClass('is-visible').attr('aria-hidden', 'true');
    });

    function notify(message, type) {
        const $notice = $('#notification');
        $notice.removeClass('success error').addClass(type || 'success').text(message).addClass('is-visible');
        clearTimeout($notice.data('timer'));
        $notice.data('timer', setTimeout(function () {
            $notice.removeClass('is-visible');
        }, 3500));
    }

    function escapeHtml(value) {
        return $('<div>').text(value == null ? '' : String(value)).html();
    }

    function productImage(product) {
        if (!product.image) return 'No image';
        return '<img class="product-thumb" src="' + escapeHtml(product.image) + '" alt="' + escapeHtml(product.name) + '">';
    }

    function renderProducts(products) {
        const $body = $('#product-table-body');
        $body.empty();
        if (!products.length) {
            $body.append('<tr><td colspan="5">No products found.</td></tr>');
            return;
        }
        products.forEach(function (product) {
            const row = $('<tr>').attr('data-product-id', product.id).hide();
            row.append(
                $('<td>').html(productImage(product)),
                $('<td>').html('<a href="index.php?' + $.param({ route: '/products/show', id: product.id }) + '">' + escapeHtml(product.name) + '</a>'),
                $('<td>').text(product.category_name || 'Uncategorized'),
                $('<td>').text('$' + Number(product.price).toFixed(2)),
                $('<td>').addClass('actions').html(
                    '<a class="btn btn-small" href="index.php?' + $.param({ route: '/products/edit', id: product.id }) + '">Edit</a>' +
                    '<button class="btn btn-danger btn-small delete-product" type="button" data-id="' + escapeHtml(product.id) + '">Delete</button>'
                )
            );
            $body.append(row);
            row.fadeIn(180);
        });
    }

    function loadProducts() {
        $.ajax({
            url: apiProducts,
            method: 'GET',
            dataType: 'json',
            data: {
                search: $('#search-input').val(),
                category_id: $('#category-filter').val()
            }
        }).done(function (response) {
            if (!response || response.success !== true) {
                notify(response && response.message ? response.message : 'Something went wrong. Please try again.', 'error');
                return;
            }
            renderProducts(response.data);
        }).fail(function () {
            notify('Something went wrong. Please try again.', 'error');
        });
    }

    $('#search-input').on('keyup', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(loadProducts, 300);
    });
    $('#category-filter').on('change', loadProducts);

    $(document).on('click', '#open-product-modal', function () {
        $('#product-modal').prop('hidden', false).addClass('is-open');
        $('#ajax-name').trigger('focus');
    });
    $(document).on('click', '#close-product-modal, #cancel-product-modal, .modal-backdrop', function () {
        $('#product-modal').prop('hidden', true).removeClass('is-open');
    });

    $('#product-form').on('submit', function (event) {
        event.preventDefault();
        $('[data-error]').text('');
        const formData = new FormData(this);
        $.ajax({
            url: apiProducts,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json'
        }).done(function (response) {
            if (response.success) {
                $('#product-modal').prop('hidden', true).removeClass('is-open');
                $('#product-form')[0].reset();
                notify(response.message, 'success');
                loadProducts();
            }
        }).fail(function (xhr) {
            let response = xhr.responseJSON;
            if (!response) {
                notify('Something went wrong. Please try again.', 'error');
                return;
            }
            if (response.errors) {
                Object.keys(response.errors).forEach(function (key) {
                    $('[data-error="' + key + '"]').text(response.errors[key]);
                });
            }
            notify(response.message || 'Something went wrong. Please try again.', 'error');
        });
    });

    $(document).on('click', '.delete-product', function () {
        if (!window.confirm('Delete this product?')) return;
        const id = $(this).data('id');
        $.ajax({
            url: 'index.php?route=/api/products/' + encodeURIComponent(id),
            method: 'DELETE',
            dataType: 'json'
        }).done(function (response) {
            if (!response.success) {
                notify(response.message || 'Could not delete product.', 'error');
                return;
            }
            $('[data-product-id="' + id + '"]').fadeOut(200, function () {
                $(this).remove();
                if (!$('#product-table-body tr').length) {
                    $('#product-table-body').html('<tr><td colspan="5">No products found.</td></tr>');
                }
            });
            notify(response.message, 'success');
        }).fail(function (xhr) {
            const response = xhr.responseJSON;
            notify(response && response.message ? response.message : 'Something went wrong. Please try again.', 'error');
        });
    });

    if ($('#product-table-body').length) loadProducts();
})(jQuery);
