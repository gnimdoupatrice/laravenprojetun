<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    {{-- <link rel="stylesheet" href={{ asset("assets/css/inscription copy.css") }}> --}}
    <link rel="stylesheet" href="{{ asset("assets/css/inscription copy.css") }}">
        
    </head>

    <body>

        <form action="{{ Route('posts.create') }}" method="post">
            @csrf

        <section class="pere">



            <div class="container">
                <div class="content-left">
                    <h2 class="title">AJOUTER UN POST</h2>


                    <div class="boxx">
                        <label for="">Baniere</label>
                        <br><br>
                        <input type="file" name="baniere" id="" >
                    </div>

                    <div class="box">
                        {{-- <label for="">Titre</label> --}}

                        <input type="text" name="titre" id="" placeholder="titre">
                    </div>

                    <div class="box">
                        {{-- <label for="">Contenu</label> --}}

                        <input type="text" name="contenue" id="" placeholder="contenue">
                    </div>

                    <div class="box">
                        



                                


                                <select class="box" name="categorie[]">
                                    <option multiple selected>Categorie </option>
                                    @foreach ($categories as $cat)
                                         <option value="{{ $cat->id}}">{{ $cat->libelle}}</option>
                                    @endforeach
                                </select>
                                   



                        

                        
                    </div>




                   
                    <div class="box">
                        <input type="date" name="date_publication" id="" placeholder="contenue">
                    </div>
                    

                    

                    

                    <div class="box">
                        <input type="submit" name="submit" id="" value="Ajouter">
                    </div>


                    


                </div>


                

            </div>
        </section>
        </form>
    </body>

</html>