<!-- Modal Filtros de Relatório -->
<div class="modal fade" id="modalRelatorio" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('relatorio.noticia') }}" method="GET" target="_blank" class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Gerar Relatório de Notícias</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <!-- Tipo de Relatório -->
                <label class="form-label">Tipo de Relatório</label>
                <select name="tipo" id="tipoRelatorio" class="form-select" required>
                    <option value="">-- selecione --</option>
                    <option value="category_id">Por Categoria</option>
                    <option value="status">Por Status</option>
                    <option value="detach">Por Destaque</option>
                </select>

                <!-- Filtro por Categoria -->
                {{-- <div class="mt-3 d-none" id="divCategoria">
                    <label class="form-label">Categoria</label>
                    <select name="category_id" class="form-select">
                        @foreach ($categorias as $categoria)
                            <option value="{{ $categoria->id }}">{{ $categoria->name }}</option>
                        @endforeach
                    </select>
                </div> --}}

                <!-- Filtro por Status -->
                <div class="mt-3 d-none" id="divStatus">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="rascunho">Rascunho</option>
                        <option value="publicado">Publicado</option>
                        <option value="arquivado">Arquivado</option>
                    </select>
                </div>

                <!-- Filtro por Destaque -->
                <div class="mt-3 d-none" id="divDetach">
                    <label class="form-label">Destaque</label>
                    <select name="detach" class="form-select">
                        <option value="normal">Normal</option>
                        <option value="destaque">Destaque</option>
                        <option value="premium">Premium</option>
                    </select>
                </div>

            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-filetype-pdf me-1"></i> Gerar PDF
                </button>
            </div>

        </form>
    </div>
</div>
