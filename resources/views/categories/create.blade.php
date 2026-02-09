
@extends('welcome')

@section(section: 'content')
    <form action="/categories/create" method="POST">

     @csrf




        <div class="mb-3">
            <label for="libelle" class="form-label">Libellé</label>
            <input type="text" name="libelle" class="form-control" id="formGroupExampleInput" placeholder="Libellé">
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>



    </form>



@endsection


