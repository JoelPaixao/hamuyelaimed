@extends('layouts._admin.main')

@section('title', 'Assessorarte - Notícias e Jogos em Rascunho')

@section('content')
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Conteúdos em Rascunho</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/admin">Home</a></li>
                    <li class="breadcrumb-item">Rascunho</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <div class="page-header-right-items">
                    <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                        <a href="{{ route('admin.news.create') }}" class="btn btn-danger">
                            <i class="feather-plus me-2"></i>
                            <span>Nova Notícia</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ page-header ] end -->

        <!-- [ Main Content ] start -->
        <div class="main-content">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card stretch stretch-full">
                        <div class="card-body p-0">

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

                            <div class="tab-content" id="draftTabsContent">
                                <!-- Aba de Notícias -->
                                <div class="tab-pane fade show active" id="news" role="tabpanel"
                                    aria-labelledby="news-tab">
                                    <div class="table-responsive p-3">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Imagem</th>
                                                    <th>Título</th>
                                                    <th>Destaque</th>
                                                    <th>Status</th>
                                                    <th>Data</th>
                                                    <th class="text-end">Ação</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($draftNews as $news)
                                                    <tr>
                                                        <td>{{ $news->id }}</td>
                                                        <td>
                                                            @if ($news->image)
                                                                <img src="{{ asset('img/news/' . $news->image) }}"
                                                                    class="img-thumbnail" style="max-width:50px;">
                                                            @else
                                                                <i class="feather-image text-muted"></i>
                                                            @endif
                                                        </td>
                                                        <td>{{ Str::limit($news->title, 40, '...') }}</td>
                                                        <td>{{ $news->detach }}</td>
                                                        <td><span
                                                                class="badge bg-secondary text-capitalize">{{ $news->status }}</span>
                                                        </td>
                                                        <td>
                                                            {{ isset($news->date) ? \Carbon\Carbon::parse($news->date)->format('d/m/Y') : $news->created_at->format('d/m/Y') }}
                                                        </td>
                                                        <td class="text-end">
                                                            <a href="{{ route('admin.news.view', ['news' => $news]) }}"
                                                                class="btn btn-light btn-sm">
                                                                <i class="feather-eye"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="7" class="text-center text-muted py-4">
                                                            Nenhuma notícia em rascunho.
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>

                                        {{-- Paginação --}}
                                        @if ($draftNews instanceof \Illuminate\Pagination\LengthAwarePaginator)
                                            <div class="p-3">
                                                {{ $draftNews->links() }}
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Aba de Jogos -->
                                <div class="tab-pane fade" id="matches" role="tabpanel" aria-labelledby="matches-tab">
                                    <div class="table-responsive p-3">
                                        <table class="table table-hover">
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
                                                @forelse ($draftMatches as $match)
                                                    <tr>
                                                        <td>{{ $match->id }}</td>
                                                        <td>{{ $match->competition_type ?? '-' }}</td>
                                                        <td>{{ $match->home_team ?? '-' }}</td>
                                                        <td>{{ $match->awya_team ?? '-' }}</td>
                                                        <td><span
                                                                class="badge bg-secondary text-capitalize">{{ $match->match_status }}</span>
                                                        </td>
                                                        <td>
                                                            {{ isset($match->season) ? \Carbon\Carbon::parse($match->match_date)->format('d/m/Y') : '-' }}
                                                        </td>
                                                        <td class="text-end">
                                                            <a href="{{ route('admin.matches.view', ['match' => $match]) }}"
                                                                class="btn btn-light btn-sm">
                                                                <i class="feather-eye"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="7" class="text-center text-muted py-4">
                                                            Nenhum jogo em rascunho.
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>

                                        {{-- Paginação --}}
                                        @if ($draftMatches instanceof \Illuminate\Pagination\LengthAwarePaginator)
                                            <div class="p-3">
                                                {{ $draftMatches->links() }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <!-- /tab-content -->

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ Main Content ] end -->
    </div>
@endsection
