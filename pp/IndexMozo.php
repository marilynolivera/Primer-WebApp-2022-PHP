<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mozo</title>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css">
    <link rel="stylesheet" href="indexmozocss.css">
</head>
<body>
    <form class= "formulario">
        <h1> Mozo</h1>
        <div class="contenedor">
        <div class="input-contenedor">
         <h2>Agregar comida o bebida</h2>
             <select class="selectcss">
                 <option>Selecionar...</option>
                 <option>Coca-Cola</option>
                 <option>Pepsi</option>
                 <option>Agua</option>
                 <option>Milanesa</option>
                 <option>Papafritas</option>
             </select>
        </div>
        </div>
        <div class="contenedor">
       <div class="input-contenedor">
        <h2>Comentario</h2>
        <input type="text" name="enviarmensaje" placeholder="Ingrese comentario">
       <div class="input-contenedor">
        <h2>Numero de mesa</h2>
        <input type="number" min="1" name="enviarmensaje" placeholder="Ingrese numero de mesa">
       </div>
       </div>
       </div>
       <input type="submit" value="Enviar Pedido" class="button">
    </form>
</body>
</html>