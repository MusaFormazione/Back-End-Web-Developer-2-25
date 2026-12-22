@extends('layouts.layout1')


@section('title','Home')
{{-- inline perchè il titolo è una semplice stringa --}}


@section('content')
    <h1>Benvenuto nella home</h1>
    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Illum cumque rem, fuga alias laudantium suscipit totam quisquam mollitia, recusandae obcaecati nostrum saepe minima aut esse exercitationem aliquam beatae. Quasi, cupiditate.</p>
@endsection


@section('head')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
@endsection

@section('footer-scripts')
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
@endsection



