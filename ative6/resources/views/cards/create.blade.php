<!DOCTYPE html>
<head>
    <mata charset
</head>
<body>
     <div class="container">
         <div class="card-body">
            <h5 class="card-title"> Nova Carta </h5>
            <form method="POST">
                @csrf 
                <div class="form-floating mb-3">
                    <label for="name" class="form-label">Nome</label>
                    <input type="text" class="form-control"
                    id="name" name="name" placeholder="Nome" />
                </div>
                <div class="form-floating mb-3">
                    <label for="class" class="form-label">Classe</label>
                    <input type="text" class="form-control"
                    id="class" name="class" placeholder="Classe" />
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="1" id="is_super" name="is_super">
                    <label class="form-check-label" for="is_super">
                        É Super Trunfo?
                    </label>
                    <div class="form-floating mb-3">
                    <label for="size" class="form-label">Tamanho</label>
                    <input type="number" class="form-control"
                    id="size" name="size" placeholder="Tamanho" />
                </div>
                </label>
                    <div class="form-floating mb-3">
                    <label for="max_deep" class="form-label">Profundidade Maxima</label>
                    <input type="number" class="form-control"
                    id="size" name="size" placeholder="Tamanho" />
                </div>
            </form>
     </div>

    </body>
        