<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<body>
    
     <h1 class="text-danger p-3 text-center">Inserisci i tuoi dati</h1>
    <form action="contact.php" method="get">
        <table class="table table-bordered w-50 mx-auto">
            <thead class="table-light">
                <tr>
                    <th>Nome</th>
                    <th>Messaggio</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><input type="text" id="name" name="name" class="form-control" placeholder="Alessandro" required></td>
                    <td><input type="text" id="message" name="message" class="form-control" placeholder="Mi manchi" required></td>
                    <td><input type="email" id="email" name="email" class="form-control" placeholder="alefaz23@gmail.com" required></td>
                </tr>
            </tbody>
            
        </table>    
        <div class="d-flex justify-content-center">
            <button type="button" class="btn btn-primary" value="send">Invia</button>
        </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>
</html>