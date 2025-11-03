<div class="row">

    {{-- Name --}}
    <div class="col-lg-4 mb-4">
        <label class="form-label">Nome da Liga</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $news->name ?? '') }}"
            placeholder="Ex: LaLiga">
    </div>

    <div class="col-lg-4 mb-4">
        <label class="form-label">Nome do País</label>
        <input type="text" name="country" class="form-control" value="{{ old('country', $news->country ?? '') }}"
            placeholder="Ex: Espanha">
    </div>

    {{-- Image --}}
    <div class="col-lg-4 mb-4">
        <label class="form-label">Logo da Liga</label>
        <input type="file" name="logo" class="form-control" accept="image/*">
        <small class="text-muted">Formatos suportados: jpg, jpeg, png, gif</small>
    </div>

    {{-- Botão de Enviar --}}
    <div class="col-12">
        <button type="submit" class="btn btn-danger"> Salvar
            <i class="feather-save ms-2"></i>
        </button>
    </div>
</div>
