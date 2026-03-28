import './bootstrap';
import $ from 'jquery';
window.$ = window.jQuery = $;

$(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr('content');

    // --- Calendar: day selection modal via AJAX ---
    const $modal = $('#modal-dia');
    const $titulo = $('#modal-dia-titulo');
    const $conteudo = $('#modal-dia-conteudo');
    let modalData = null;
    let escalasNoDia = [];

    $(document).on('click', '.js-day-cell', function () {
        const data = $(this).data('dia');
        modalData = data;

        $.post({
            url: '/calendario/dia',
            data: { data: data, _token: csrfToken },
            success: function (res) {
                $titulo.text(res.dataFormatada);
                escalasNoDia = res.escalas;
                renderModal();
                $modal.removeClass('hidden');
            }
        });
    });

    function renderModal() {
        if (escalasNoDia.length === 0) {
            $conteudo.html('<p class="text-gray-400 text-sm text-center py-4">Nenhum plantão neste dia.</p>');
            return;
        }

        var html = '';
        escalasNoDia.forEach(function (e) {
            html += '<div class="space-y-1.5 p-3 rounded-lg bg-gray-50">' +
                '<div class="flex items-center gap-2">' +
                '<span class="w-3 h-3 rounded-full flex-shrink-0" style="background-color: ' + e.cor + '"></span>' +
                '<span class="font-medium text-gray-800 text-sm">' + e.nome + '</span>' +
                '</div>' +
                '<input type="date" data-escala-id="' + e.id + '" value="' + modalData + '" ' +
                'class="js-data-nova w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">' +
                '</div>';
        });

        html += '<button id="btn-confirmar-mover" class="w-full mt-4 px-4 py-2.5 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-xl transition-colors">Confirmar</button>';
        $conteudo.html(html);
    }

    // Coleta movimentos dos inputs
    function coletarMovimentos() {
        var movimentos = [];
        $('.js-data-nova').each(function () {
            var dataNova = $(this).val();
            var escalaId = $(this).data('escala-id');
            if (dataNova && dataNova !== modalData) {
                movimentos.push({ escala_id: escalaId, data_original: modalData, data_nova: dataNova });
            }
        });
        return movimentos;
    }

    // Salva movimentos no backend e recarrega
    function salvarMovimentos(movimentos, $btn) {
        $btn.prop('disabled', true).text('Salvando...');
        $.post({
            url: '/calendario/mover',
            contentType: 'application/json',
            data: JSON.stringify({ movimentos: movimentos, _token: csrfToken }),
            success: function () { window.location.reload(); },
            error: function () { $btn.prop('disabled', false).text('Confirmar'); }
        });
    }

    var movimentosPendentes = [];

    // Confirmar — checa conflitos antes de salvar
    $(document).on('click', '#btn-confirmar-mover', function () {
        var $btn = $(this);
        var movimentos = coletarMovimentos();

        if (movimentos.length === 0) {
            $modal.addClass('hidden');
            return;
        }

        $btn.prop('disabled', true).text('Verificando...');

        $.post({
            url: '/calendario/checar-conflitos',
            contentType: 'application/json',
            data: JSON.stringify({ movimentos: movimentos, _token: csrfToken }),
            success: function (res) {
                if (res.conflitos.length > 0) {
                    movimentosPendentes = movimentos;
                    mostrarModalConflito(res.conflitos);
                    $btn.prop('disabled', false).text('Confirmar');
                } else {
                    salvarMovimentos(movimentos, $btn);
                }
            },
            error: function () {
                $btn.prop('disabled', false).text('Confirmar');
            }
        });
    });

    // Modal de conflito
    var $modalConflito = $('#modal-conflito');

    function mostrarModalConflito(conflitos) {
        var html = '';
        conflitos.forEach(function (c) {
            html += '<div class="text-sm text-gray-700">' +
                '<p><span class="font-semibold">' + c.escala_movida + '</span> em <span class="font-semibold">' + c.data_nova + '</span> conflita com:</p>' +
                '<div class="mt-1 space-y-1">';
            c.conflita_com.forEach(function (e) {
                html += '<div class="flex items-center gap-2 p-2 rounded bg-red-50">' +
                    '<span class="w-3 h-3 rounded-full" style="background-color: ' + e.cor + '"></span>' +
                    '<span class="font-medium">' + e.nome + '</span></div>';
            });
            html += '</div></div>';
        });
        $('#modal-conflito-conteudo').html(html);
        $modalConflito.removeClass('hidden');
    }

    $('#btn-conflito-voltar').on('click', function () {
        $modalConflito.addClass('hidden');
        movimentosPendentes = [];
    });

    $('#btn-conflito-salvar').on('click', function () {
        $modalConflito.addClass('hidden');
        salvarMovimentos(movimentosPendentes, $(this));
    });

    // Close modal dia
    $('#modal-dia-fechar').on('click', function () { $modal.addClass('hidden'); });
    $modal.on('click', function (e) {
        if (e.target === this) { $modal.addClass('hidden'); }
    });

    // --- Escala Form: color picker ---
    $(document).on('click', '.js-cor-btn', function () {
        const cor = $(this).data('cor');
        $('#cor-input').val(cor);
        $('.js-cor-btn').removeClass('border-gray-800 scale-110').addClass('border-transparent');
        $(this).removeClass('border-transparent').addClass('border-gray-800 scale-110');
    });

    // --- Escala Form: tipo_escala toggle ciclo_dias ---
    $(document).on('change', '#tipo-escala', function () {
        $('#ciclo-dias-container').toggleClass('hidden', $(this).val() !== 'customizado');
    });

    // --- Escala Lista: inline delete confirmation ---
    $(document).on('click', '.js-delete-toggle', function () {
        const id = $(this).data('escala-id');
        $('.js-confirm-delete').addClass('hidden');
        $('#confirm-' + id).removeClass('hidden');
    });

    $(document).on('click', '.js-cancel-delete', function () {
        $(this).closest('.js-confirm-delete').addClass('hidden');
    });

    // --- Auth forms: loading state on submit ---
    $(document).on('submit', '.js-auth-form', function () {
        const $btn = $(this).find('button[type="submit"]');
        $btn.prop('disabled', true);
        $btn.find('.js-label').addClass('hidden');
        $btn.find('.js-loading').removeClass('hidden');
    });
});
