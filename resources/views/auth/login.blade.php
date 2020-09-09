@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body class="corpo ">
    <div class="container ">
        <div class="row justify-content-center mt-5  d-flex align-items-center">
            <div class="col-md-8">
                <div class="">
                    <div class=" text-dark">{{ __('Login') }}</div>
    
                    <div class="card-body">
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
    
                            <div class="form-group row">
                                <label for="email"
                                    class="col-sm-4 col-form-label text-dark text-md-right">{{ __('E-Mail ') }}</label>
    
                                <div class="col-md-6">
                                    <input id="email" type="email"
                                        class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email"
                                        value="{{ old('email') }}" required autofocus placeholder="Insere o seu email">
    
                                    @if ($errors->has('email'))
                                    <span class="invalid-feedback">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>
    
                            <div class="form-group row">
                                <label for="password"
                                    class="col-md-4 col-form-label text-dark text-md-right">{{ __('Senha') }}</label>
    
                                <div class="col-md-6">
                                    <input id="password" type="password"
                                        class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}"
                                        name="password" required placeholder="Insere a sua senha">
    
                                    @if ($errors->has('password'))
                                    <span class="invalid-feedback">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>
    
                            <div class="form-group row">
                                <div class="col-md-6 offset-md-4">
                                    <div class="checkbox text-dark">
                                        <label>
                                            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                                            {{ __('Lembrar senha') }}
                                        </label>
                                    </div>
                                </div>
                               
    
                            </div>
    
                            <div class="form-group row mb-0">
                                <div class="col-md-8 offset-md-4">
                                    <button type="submit" class="btn btn-outline-secondary">
                                        {{ __('Entrar') }}
                                    </button>
                                    <a class=" btn btn-outline-primary" href="{{ route('register') }}">{{ __('Cadastrar') }}</a>
                                    <div class="col-md-6 offset-md-4">
                                        <div class="">
                                        
                                        </div>
                                    </div>
    
                                    <a class="btn btn-link text-dark" href="{{ route('password.request') }}">
                                        {{ __('Esqueci minha senha?') }}
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
@endsection