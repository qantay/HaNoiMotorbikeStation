@extends('layout.main')

@section('title','Home')

@section('content')

<main class="col col-lg-12 d-flex flex-column justify-content-around align-items-center  my-2">
        <div class="d-flex flex-row justify-content-center align-items-center">
            <input class="search-bar p-2 " type="search" placeholder="Enter to search">
            <button class="btn p-2" id="search-btn">Search</button>
        </div>

        <details>
            <summary>
                Click here!
            </summary>
            <p>
                Once upon a time.....
            </p>
        </details>
</main>

@endsection