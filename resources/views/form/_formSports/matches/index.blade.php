<div class="row">

    {{-- Font da notícia --}}
    {{-- <div class="col-lg-4 mb-4">
        <label class="form-label">Fonte da Notícia</label>
        <input type="text" name="font" class="form-control" value="{{ old('font', $match->font ?? '') }}"
            placeholder="Ex: Assessorarte">
    </div> --}}
    
    {{-- Team De casa --}}
    <div class="col-lg-4 mb-4">
        <label class="form-label">Equipa de Casa</label>
        <input type="text" name="home_team" class="form-control" value="{{ old('home_team', $match->home_team ?? '') }}"
            placeholder="Ex: Real Madrid">
    </div>

    {{-- Team De fora --}}
    <div class="col-lg-4 mb-4">
        <label class="form-label">Equipa de Fora</label>
        <input type="text" name="away_team" class="form-control"
            value="{{ old('away_team', $match->away_team ?? '') }}" placeholder="Ex: Barcelona">
    </div>

    {{-- Golos De casa --}}
    <div class="col-lg-4 mb-4">
        <label class="form-label">Golos da equipa de Casa</label>
        <input type="number" name="home_goals" class="form-control"
            value="{{ old('home_goals', $match->home_goals ?? '') }}" placeholder="Ex: 0" min="0">
    </div>

    {{-- Golos De fora --}}
    <div class="col-lg-4 mb-4">
        <label class="form-label">Golos da equipa de Fora</label>
        <input type="number" name="away_goals" class="form-control"
            value="{{ old('away_goals', $match->away_goals ?? '') }}" placeholder="Ex: 0" min="0">
    </div>

    {{-- Liga --}}
    <div class="col-lg-4 mb-4">
        <label class="form-label">Liga</label>
        <select class="form-control" name="league_id">
            <option value="{{ old('league_id', $match->league->name ?? '') }}">{{ $match->league->name ?? 'Selecione' }}</option>
            @foreach ($leagues as $league)
                <option value="{{ $league->id }}"
                    {{ isset($match) && $match->leagues->contains($league->id) ? 'selected' : '' }}>
                    {{ $league->name }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Estado da Partida --}}
    <div class="col-lg-4 mb-4">
        <label class="form-label">Estado da Partida</label>
        <select class="form-control" name="match_status">
            <option value="{{ old('match_status', $match->match_status ?? '') }}" selected>
                {{ $match->match_status ?? 'Selecione' }}
            </option>
            <option value="Agendado">Agendado</option>
            <option value="Final">Final</option>
            <option value="Adiado">Adiado</option>
        </select>
    </div>

    {{-- Estado da Competição --}}
    <div class="col-lg-4 mb-4">
        <label class="form-label">Estado da Competição</label>
        <select class="form-control" name="competition_type">
            <option value="{{ old('competition_type', $match->competition_type ?? '') }}" selected>
                {{ $match->competition_type ?? 'Selecione' }}
            </option>
            <option value="Nacional">Nacional</option>
            <option value="Internacional">Internacional</option>
        </select>
    </div>

    {{-- Name of Tag --}}
    {{-- <div class="col-lg-4 mb-4">
        <label class="form-label">Tags</label>
        <select class="form-control" name="tags[]">
            <option value="">-- Selecione uma categoria --</option>
            @foreach ($tags as $tag)
                <option value="{{ $tag->id }}"
                    {{ isset($match) && $match->tags->contains($tag->id) ? 'selected' : '' }}>
                    {{ $tag->name }}
                </option>
            @endforeach
        </select>
    </div> --}}

    {{-- Categoria --}}
    {{-- <div class="col-lg-4 mb-4">
        <label class="form-label">Categoria da Notícia</label>
        <select class="form-control" name="category_id" data-select2-selector="category">
            <option value="">-- Selecione uma categoria --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id', $match->category_id ?? '') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div> --}}

    {{-- Autor --}}
    @can('is-editor')
        {{-- Destaque --}}
        <div class="col-lg-4 mb-4">
            <label class="form-label">Destaque</label>
            <select class="form-control" name="detach" data-select2-selector="detach">
                <option value="{{ old('detach', $match->detach ?? '') }}" selected>
                    {{ $match->detach ?? 'Selecione' }}
                </option>
                <option value="normal">Normal</option>
                <option value="destaque">Destaque</option>
                <option value="premium">Premium</option>
            </select>
        </div>

        {{-- Status --}}
        <div class="col-lg-4 mb-4">
            <label class="form-label">Status</label>
            <select class="form-control" name="status" data-select2-selector="status">
                <option value="{{ old('status', $match->status ?? '') }}" selected>
                    {{ $match->status ?? 'Selecione' }}
                </option>
                <option value="arquivado"> Arquivado</option>
                <option value="publicado"> Publicado</option>
                <option value="rascunho"> Rascunho</option>
            </select>
        </div>
    @endcan

    {{-- Ano da Temporada --}}
    <div class="col-lg-4 mb-4">
        <label class="form-label">Temporada</label>
        <input type="number" name="season" class="form-control"
            value="{{ old('season', $match->season ?? date('Y')) }}"
            max="{{ date('Y') }}" min="1900"step="1">
    </div>

    {{-- Data da partida --}}
    <div class="col-lg-4 mb-4">
        <label class="form-label">Data da Partida</label>
        <input type="date" name="match_date" class="form-control"
            value="{{ old('match_date', $match->match_date ?? date('Y-m-d')) }}">
    </div>

    {{-- Logo do da Equipa de Casa --}}
    <div class="col-lg-4 mb-4">
        <label class="form-label">Logo da Equipa de Casa</label>
        <input type="file" name="home_logo" class="form-control" accept="image/*">
        <small class="text-muted">Formatos suportados: jpg, jpeg, png, gif</small>
    </div>

    {{-- Logo do da Equipa de Fora --}}
    <div class="col-lg-4 mb-4">
        <label class="form-label">Logo da Equipa de Casa</label>
        <input type="file" name="away_logo" class="form-control" accept="image/*">
        <small class="text-muted">Formatos suportados: jpg, jpeg, png, gif</small>
    </div>

    {{-- @if ($match->image)
        <div class="col-lg-4 mb-4">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="remove_image" name="remove_image">
                <label class="form-check-label text-danger" for="remove_image">Remover imagem atual</label>
            </div>

            <div class="mt-2">

                <img src="{{ asset('storage/' . $match->image) }}" alt="Imagem atual" class="img-thumbnail"
                    style="max-width: 200px;">
            </div>
        </div>
    @endif --}}

    {{-- Descrição --}}
    {{-- <div class="col-12 mb-4">
        <label class="form-label">Texto</label>
        <textarea name="description" id="editor" rows="4">{{ old('description', $match->description ?? '') }}</textarea>
    </div> --}}

    {{-- Botão de Enviar --}}
    <div class="col-12">
        <button type="submit" class="btn btn-danger"> Salvar
            <i class="feather-save ms-2"></i>
        </button>
    </div>
</div>
