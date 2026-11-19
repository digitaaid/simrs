@extends('adminlte::page')

@section('content_top_nav_left')
    <li class="nav-item d-none d-sm-inline-block">
        <a href="{{ route('profil') }}" class="nav-link">{{ Auth::user()->name }} </a>
    </li>
@endsection

@section('title', $title ?? config('app.name'))

@section('content_header')
    <div></div>
@stop

@section('content')
    {{ $slot }}
@stop
@section('js')
    <script>
        function formatRibuan(value) {
            value = value.replace(/\D/g, ''); // Hapus karakter non-digit
            return value.replace(/\B(?=(\d{3})+(?!\d))/g, '.'); // Tambahkan titik setiap ribuan
        }

        (function() {
            let scrollTicking = false;

            function updateOnePageScrollSpy() {
                scrollTicking = false;
                const nav = document.querySelector('.onepage-nav');
                const content = document.querySelector('.onepage-content');
                if (!nav || !content) return;

                const links = Array.from(nav.querySelectorAll('a.nav-link[href^="#"]'));
                if (!links.length) return;

                let activeHref = null;
                const offset = 130;

                links.forEach(link => {
                    const href = link.getAttribute('href');
                    if (!href || href === '#') return;
                    const target = document.getElementById(href.slice(1));
                    if (!target) return;
                    const rect = target.getBoundingClientRect();
                    if (rect.top <= offset) {
                        activeHref = href;
                    }
                });

                if (!activeHref) {
                    const firstValid = links.find(l => {
                        const h = l.getAttribute('href');
                        return h && h.length > 1 && document.getElementById(h.slice(1));
                    });
                    activeHref = firstValid ? firstValid.getAttribute('href') : null;
                }

                links.forEach(link => {
                    const isMatch = activeHref && link.getAttribute('href') === activeHref;
                    link.classList.toggle('active', Boolean(isMatch));
                });
            }

            document.addEventListener('click', function(e) {
                const link = e.target.closest('.onepage-nav a.nav-link[href^="#"]');
                if (!link) return;
                const href = link.getAttribute('href');
                if (!href || href === '#') return;
                const target = document.getElementById(href.slice(1));
                if (!target) return;

                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                link.closest('.onepage-nav').querySelectorAll('a.nav-link').forEach(a => a.classList.remove('active'));
                link.classList.add('active');
            });

            window.addEventListener('scroll', function() {
                if (!scrollTicking) {
                    scrollTicking = true;
                    window.requestAnimationFrame(updateOnePageScrollSpy);
                }
            }, { passive: true });

            document.addEventListener('DOMContentLoaded', updateOnePageScrollSpy);
            document.addEventListener('livewire:navigated', updateOnePageScrollSpy);
        })();
    </script>
@endsection
@section('css')
    <style>
        .input-group-xs>.form-control:not(textarea),
        .input-group-xs>.custom-select {
            height: calc(1.4rem + 2px);
        }

        .input-group-xs>.form-control,
        .input-group-xs>.custom-select,
        .input-group-xs>.input-group-prepend>.input-group-text,
        .input-group-xs>.input-group-append>.input-group-text,
        .input-group-xs>.input-group-prepend>.btn,
        .input-group-xs>.input-group-append>.btn {
            padding: .125rem .25rem;
            font-size: 0.75rem;
            line-height: 1.5;
            border-radius: 0.15rem;
        }

        .input-group-xs>.custom-select {
            padding-right: 1.75rem;
        }

        .input-group-xs+.form-control-feedback.fa,
        .input-group-xs+.form-control-feedback.fas,
        .input-group-xs+.form-control-feedback.far,
        .input-group-xs+.form-control-feedback.fab,
        .input-group-xs+.form-control-feedback.fal,
        .input-group-xs+.form-control-feedback.fad,
        .input-group-xs+.form-control-feedback.svg-inline--fa,
        .input-group-xs+.form-control-feedback.ion {
            line-height: calc(1.4rem + 2px);
        }

        .form-group-xs {
            margin: 0 !important;
        }

        .form-group-xs .form-control+.form-control-feedback.fa,
        .form-group-xs .form-control+.form-control-feedback.fas,
        .form-group-xs .form-control+.form-control-feedback.far,
        .form-group-xs .form-control+.form-control-feedback.fab,
        .form-group-xs .form-control+.form-control-feedback.fal,
        .form-group-xs .form-control+.form-control-feedback.fad,
        .form-group-xs .form-control+.form-control-feedback.svg-inline--fa,
        .form-group-xs .form-control+.form-control-feedback.ion {
            line-height: calc(1.4rem + 2px);
        }

        html {
            scroll-behavior: smooth;
        }

        @media (min-width: 768px) {
            .onepage-nav {
                position: sticky;
                top: 70px;
                align-self: flex-start;
                max-height: calc(100vh - 85px);
                overflow-y: auto;
                z-index: 10;
            }
        }

        .onepage-content > div[id] {
            scroll-margin-top: 70px;
        }
    </style>
@endsection
@section('plugins.Select2', true)
{{-- @section('plugins.Datatables', true) --}}
@section('plugins.BsCustomFileInput', true)
@section('plugins.BootstrapSwitch', true)
