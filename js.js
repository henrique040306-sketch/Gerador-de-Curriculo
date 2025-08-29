$(document).ready(function() {
    $("#addEducacao").click(function() {
        let html = '<div class="mb-3 educacao-item">' +
            '<input type="text" name="educacao[][curso]" placeholder="Curso" class="form-control mb-1">' +
            '<input type="text" name="educacao[][instituicao]" placeholder="Instituição" class="form-control mb-1">' +
            '<input type="text" name="educacao[][inicio]" placeholder="Ano início" class="form-control mb-1">' +
            '<input type="text" name="educacao[][fim]" placeholder="Ano fim" class="form-control mb-1">' +
            '<button type="button" class="btn btn-danger btn-sm remove-item">Remover</button>' +
            '</div>';
        $("#educacaoContainer").append(html);
    });

    $("#addExperiencia").click(function() {
        let html = '<div class="mb-3 experiencia-item">' +
            '<input type="text" name="experiencia[][cargo]" placeholder="Cargo" class="form-control mb-1">' +
            '<input type="text" name="experiencia[][empresa]" placeholder="Empresa" class="form-control mb-1">' +
            '<input type="text" name="experiencia[][inicio]" placeholder="Início" class="form-control mb-1">' +
            '<input type="text" name="experiencia[][fim]" placeholder="Fim" class="form-control mb-1">' +
            '<textarea name="experiencia[][descricao]" placeholder="Descrição" class="form-control mb-1"></textarea>' +
            '<button type="button" class="btn btn-danger btn-sm remove-item">Remover</button>' +
            '</div>';
        $("#experienciaContainer").append(html);
    });

    $("#addReferencia").click(function() {
        let html = '<div class="mb-3 referencia-item">' +
            '<input type="text" name="referencia[][nome]" placeholder="Nome" class="form-control mb-1">' +
            '<input type="text" name="referencia[][empresa]" placeholder="Empresa" class="form-control mb-1">' +
            '<input type="text" name="referencia[][contato]" placeholder="Contato" class="form-control mb-1">' +
            '<button type="button" class="btn btn-danger btn-sm remove-item">Remover</button>' +
            '</div>';
        $("#referenciaContainer").append(html);
    });

    $(document).on('click', '.remove-item', function() {
        $(this).parent().remove();
    });
});
