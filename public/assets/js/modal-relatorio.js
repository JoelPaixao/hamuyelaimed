document.getElementById('tipoRelatorio').addEventListener('change', function () {

    // esconder todos
    document.getElementById('divCategoria').classList.add('d-none');
    document.getElementById('divStatus').classList.add('d-none');
    document.getElementById('divDetach').classList.add('d-none');

    // mostrar o correto
    if (this.value === 'category_id') {
        document.getElementById('divCategoria').classList.remove('d-none');
    }

    if (this.value === 'status') {
        document.getElementById('divStatus').classList.remove('d-none');
    }

    if (this.value === 'detach') {
        document.getElementById('divDetach').classList.remove('d-none');
    }
});
