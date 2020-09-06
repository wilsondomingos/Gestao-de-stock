@extends('layout.app', ["current" => "home"])

@section('body')
<link rel="stylesheet" href="{{ asset('css/novostyle.css') }}">
<div class="jumbotron  border border-info imag">
    <div class="row">
        <div class="card-deck">
            <div class="card border border apo">
                <div class="card-body">
                    <h5 class="card-title text-info">Cadastro de produtos</h5>
                    <p class="card=text text-info">
                        Aqui você cadastra todos os seus produtos.
                        Só não se esqueça de cadastrar previamente as categorias
                    </p>
                    <a href="/produtos" class="btn btn-primary">Cadastre seus produtos</a>
                </div>
            </div>
            <div class="card border border apo">
                <div class="card-body">
                    <h5 class="card-title text-info">Cadastro de Categorias</h5>
                    <p class="card=text text-info">
                        Cadastre as categorias dos seus produtos
                    </p>
                    <a href="/categorias" class="btn btn-primary">Cadastre suas categorias</a>
                </div>
            </div>            
        </div>
        
    </div>
    
</div>
<div class="card-footer bg-info">      
</div>


@endsection