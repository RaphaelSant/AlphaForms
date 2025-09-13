<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.min.js"></script>

<script src="<?php echo BASE_URL; ?>/dist/js/vendor.js"></script>
<script src="<?php echo BASE_URL; ?>/dist/js/adminx.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>

<script>
    // Função para copiar o link (usada dentro do modal)
    function copiarLink(button, token) {
        const link = "<?php echo BASE_URL; ?>/questionario/" + token;
        navigator.clipboard.writeText(link).then(function () {
            button.textContent = 'Copiado!';
            button.classList.remove('btn-primary');
            button.classList.add('btn-success');
            setTimeout(() => {
                button.textContent = 'Copiar Link';
                button.classList.remove('btn-success');
                button.classList.add('btn-primary');
            }, 2000);
        });
    }

    $(document).ready(function () {
        // 1. APLICA A MÁSCARA DE TELEFONE (SE A PÁGINA TIVER O CAMPO)
        $('#telefone').mask('(00) 00000-0000');

        // 2. LÓGICA DE EXCLUSÃO (RESTAURADA)
        $('.delete-btn').on('click', function (e) {
            e.preventDefault();
            var pacienteId = $(this).data('id');
            var pacienteName = $(this).data('name');
            var form = $('#deleteForm');
            var actionUrl = "<?php echo BASE_URL; ?>/pacientes/excluir/" + pacienteId;
            form.attr('action', actionUrl);

            Swal.fire({
                title: 'Você tem certeza?',
                text: "Deseja realmente excluir o paciente " + pacienteName + "? Esta ação não pode ser desfeita!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sim, excluir!',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

        // 3. LÓGICA DO MODAL DE TOKENS (CORRIGIDA)
        $('#tokensModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var patientId = button.data('patient-id');
            var modal = $(this);
            var container = modal.find('#tokens-list-container');

            container.html('<p>Carregando tokens...</p>');

            $.getJSON("<?php echo BASE_URL; ?>/pacientes/tokens/" + patientId, function (tokens) {
                if (!tokens || tokens.length === 0) {
                    container.html('<p>Nenhum link foi gerado para este paciente.</p>');
                    return;
                }

                var tableHtml = '<table class="table table-sm"><thead><tr><th>Status</th><th>Gerado em</th><th>Ação</th></tr></thead><tbody>';
                tokens.forEach(function (token) {
                    var dataFormatada = new Date(token.criado_em).toLocaleString('pt-BR');
                    tableHtml += `
                            <tr>
                                <td><span class="badge badge-primary">${token.status}</span></td>
                                <td>${dataFormatada}</td>
                                <td>
                                    <button class="btn btn-sm btn-primary" onclick="copiarLink(this, '${token.token}')">Copiar Link</button>
                                </td>
                            </tr>
                        `;
                });
                tableHtml += '</tbody></table>';
                container.html(tableHtml);
            }).fail(function () {
                container.html('<p class="text-danger">Erro ao carregar os tokens. Tente novamente.</p>');
            });
        });
    });
</script>
</body>

</html>