@extends('layouts._site.main')
@section('title', 'Galeria de Fotos | Assessorarte')
@section('content')
    <link rel="stylesheet" href="{{ url('flipbook/assets/style.css') }}">

    <div class="breadcumb-wrapper">
        <div class="container">
            <ul class="breadcumb-menu">
                <li><a href="home-newspaper.html">Home</a></li>
                <li>Galeria</li>
            </ul>
        </div>
    </div>
    <section class="space-top space-extra-bottom">
        <div class="container">
            <div class="row">
                <div class="col-xxl-9 col-lg-8">
                    <div class="row gy-30 filter-active">
                        {{-- Loop de galerias com fallback --}}
                        @forelse ($galeries as $galery)
                            <div class="filter-item col-xl-4 col-sm-6">
                                <div class="blog-style1">
                                    <div class="blog-img img-size">
                                        <a class="hover-line" data-bs-toggle="modal"
                                            data-bs-target="#modalGalery{{ $galery->id }}" id="img">
                                            <img class="rounded"
                                                @if ($galery->image) src="{{ asset('img/galeries/' . $galery->image) }}"
                                            @else
                                                src="{{ asset('img/galeries/pdfimg.png') }}" @endif
                                                alt="{{ $galery->title }}">
                                        </a>
                                    </div>

                                    <h3 class="box-title-20">
                                        <a class="hover-line" data-bs-toggle="modal"
                                            data-bs-target="#modalGalery{{ $galery->id }}" id="img">
                                            {{ Str::limit($galery->title, 20, '...') }}
                                        </a>
                                    </h3>

                                    <div class="blog-meta">
                                        <a href="#">
                                            <i class="fal fa-calendar-days"></i>{{ $galery->updated_at->format('d M, Y') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                            {{-- Inicio do modal --}}
                            <div class="modal fade" id="modalGalery{{ $galery->id }}" tabindex="-1"
                                aria-labelledby="exampleModalLabel{{ $galery->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-xl">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="exampleModalLabel{{ $galery->id }}">
                                                {{ $galery->title }}</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row align-items-start">
                                                <div class="col-md-4 ms-4 img-galery">
                                                    <img src="{{ asset('img/galeries/' . $galery->image) }}"
                                                        alt="">
                                                </div>
                                            </div>
                                            <div class="description-galery">
                                                <ul class="list-group list-group-flush" style="background: ">
                                                    <li class="list-group-item">Título: <b> {{ $galery->title }}</b>
                                                    </li>
                                                    <li class="list-group-item">Data:
                                                        {{ $galery->updated_at->format('d M, Y') }}</li>
                                                    <li class="list-group-item">Descrição:
                                                        {{ $galery->description ?? 'N/A' }}
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Fechar</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- fim do modal --}}
                        @empty
                            <div class="col-12 text-center my-5">
                                <p class="alert alert-warning fs-5 py-4 px-5">
                                    Nenhuma galeria encontrada no momento.
                                </p>
                            </div>
                        @endforelse
                    </div>

                    {{-- Botão "Ver Mais" só aparece se houver imagens --}}
                    <div class="th-pagination mt-40">
                        {{ $galeries->links('vendor.pagination.custom') }}
                    </div>
                </div>

                <div class="col-xxl-3 col-lg-4 sidebar-wrap">
                    <aside class="sidebar-area">
                        <div class="widget widget_search">
                            <form class="search-form">
                                <input type="text" placeholder="Enter Keyword">
                                <button type="submit"><i class="far fa-search"></i></button>
                            </form>
                        </div>

                        {{-- Sessão de categorias --}}

                        @include('layouts._site.categoryPages')

                        {{-- Fim de Sessão de categorias --}}

                        {{-- Sessão dos Posts Recentes --}}

                        @include('layouts._site.RecentPosts')

                        {{-- Fim de Sesssão dos Postes Recentes --}}
                        <br>

                        {{-- Publicidades --}}

                        @include('layouts._site.Ads')

                        {{-- Fim das Publicidades --}}

                        {{-- Tags Populares --}}

                        @include('layouts._site.PopularTags')

                        {{-- Fim das Tags Populares --}}

                        {{-- Subscrição --}}

                        @include('layouts._site.subscriptionInPages')

                        {{-- Fim de Subscrição --}}
                    </aside>
                </div>
            </div>
        </div>
    </section>
    <script>
        function take() {
            let id = document.querySelector('#galeryId').value
            window.alert(id);
        }
    </script>
@endsection
