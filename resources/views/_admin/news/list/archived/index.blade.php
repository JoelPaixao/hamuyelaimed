@extends('layouts._admin.main')

@section('title', 'Assessorarte - Arquivados')

@section('content')
    <div class="nxl-content">
        <!-- [ Page Header ] -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Conteúdos Arquivados</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/admin">Home</a></li>
                    <li class="breadcrumb-item">Arquivados</li>
                </ul>
            </div>
        </div>

        <!-- [ Main Content ] -->
        <div class="main-content">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card stretch stretch-full">
                        <div class="card-body">

                            <!-- Abas -->
                            <ul class="nav nav-tabs" id="draftTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="news-tab" data-bs-toggle="tab"
                                        data-bs-target="#news" type="button" role="tab" aria-controls="news"
                                        aria-selected="true">
                                        Notícias
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="matches-tab" data-bs-toggle="tab" data-bs-target="#matches"
                                        type="button" role="tab" aria-controls="matches" aria-selected="false">
                                        Jogos
                                    </button>
                                </li>
                            </ul>

                            <!-- [ Conteúdo das Abas ] -->
                            <div class="tab-content" id="archivedTabsContent">

                                {{-- =================== ABA NOTÍCIAS =================== --}}
                                <div class="tab-pane fade show active" id="news" role="tabpanel"
                                    aria-labelledby="news-tab">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Imagem</th>
                                                    <th>Título</th>
                                                    <th>Status</th>
                                                    <th>Data</th>
                                                    <th class="text-end">Ações</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($archivedNews as $news)
                                                    <tr>
                                                        <td>{{ $news->id }}</td>
                                                        <td>
                                                            @if ($news->image)
                                                                <img src="{{ asset('img/news/' . $news->image) }}"
                                                                    alt="Imagem" class="img-thumbnail"
                                                                    style="max-width:50px; max-height:50px;">
                                                            @else
                                                                <i class="feather-image"></i>
                                                            @endif
                                                        </td>
                                                        <td>{{ Str::limit($news->title, 40, '...') }}</td>
                                                        <td><span class="badge bg-secondary">{{ $news->status }}</span></td>
                                                        <td>{{ $news->created_at->format('d/m/Y') }}</td>
                                                        <td class="text-end">
                                                            <a href="{{ route('admin.news.view', ['news' => $news]) }}"
                                                                class="btn btn-light btn-sm">
                                                                <i class="feather-eye"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="6" class="text-center text-muted py-4">
                                                            Nenhuma notícia arquivada.
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="p-3">
                                        {{ $archivedNews->links() }}
                                    </div>
                                </div>

                                {{-- =================== ABA PARTIDAS =================== --}}
                                <div class="tab-pane fade" id="matches" role="tabpanel" aria-labelledby="matches-tab">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Competição</th>
                                                    <th>Equipa A</th>
                                                    <th>Equipa B</th>
                                                    <th>Estado da Partidas</th>
                                                    <th>Temporada</th>
                                                    <th class="text-end">Ação</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($archivedMatches as $match)
                                                    <tr>
                                                        <td>{{ $match->id }}</td>
                                                        <td>{{ $match->competition_type ?? '-' }}</td>
                                                        <td>{{ $match->home_team ?? '-' }}</td>
                                                        <td>{{ $match->away_team ?? '-' }}</td>
                                                        <td><span
                                                                class="badge bg-secondary text-capitalize">{{ $match->match_status }}</span>
                                                        </td>
                                                        <td>
                                                            {{ isset($match->match_date) ? \Carbon\Carbon::parse($match->match_date)->format('d/m/Y') : '-' }}
                                                        </td>
                                                        <td class="text-end">
                                                            <a href="#"
                                                                class="btn btn-light btn-sm">
                                                                <i class="feather-eye"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="7" class="text-center text-muted py-4">
                                                            Nenhuma partida arquivada.
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="p-3">
                                        {{ $archivedMatches->links() }}
                                    </div>
                                </div>

                            </div> <!-- tab-content -->

                        </div> <!-- card-body -->
                    </div> <!-- card -->
                </div>
            </div>
        </div>
    </div>
@endsection
