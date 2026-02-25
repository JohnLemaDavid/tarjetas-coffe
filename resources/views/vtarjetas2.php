<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tarjetas Coffee SAC</title>
    <!-- Font Awesome Icons -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
    />
    <!-- Stylesheet 
    <link rel="stylesheet" href="style.css" />-->
  </head>
  <style>
      
    * {
      padding: 0;
      margin: 0;
      box-sizing: border-box;
    }
    body {
      background-color: #eef5ff;
    }
    .wrapper {
      width: 100%;
      position: absolute;
      transform: translate(-50%, -50%);
      top: 50%;
      left: 50%;
      display: grid;
      place-items: center;
      gap: 15px;
    }
    .container {
      height: 200px;
      width: 200px;
      background-color: #ffffff;
      box-shadow: 0 0 25px rgba(17, 1, 68, 0.08);
      border-radius: 8px;
      position: relative;
      cursor: pointer;
    }
    input[type="radio"] {
      -webkit-appearance: none;
      position: relative;
      width: 100%;
      cursor: pointer;
    }
    input[type="radio"]:after {
      position: absolute;
      font-family: "Font Awesome 5 Free";
      font-weight: 400;
      content: "\f111";
      font-size: 18px;
      color: #478bfb;
      right: 10px;
      top: -5px;
    }
    input[type="radio"]:checked:after {
      font-weight: 900;
      content: "\f058";
      color: #478bfb;
    }
    .container img {
      width: 70%;
      position: absolute;
      margin: auto;
      left: 0;
      right: 0;
      top: 0;
      bottom: 0;
      cursor: pointer;
    }
    @media screen and (min-width: 950px) {
      .wrapper {
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
      }
      .container {
        height: 300px;
        width: 300px;
      }
      input[type="checkbox"]:after {
        font-size: 22px;
      }
    }
    
    
    
    
    .text-center{
    	color:#000;	
    	text-transform:uppercase;
        font-size: 23px;
        margin: -50px 0 80px 0;
        display: block;
        text-align: center;
    }
    .box{
    	position:absolute;
    	left:50%;
    	top:50%;
    	transform: translate(-50%,-50%);
        background-color: rgba(0, 0, 0, 0.89);
    	border-radius:3px;
    	padding:70px 100px;
    }
    .input-container{
    	position:relative;
    	margin-bottom:25px;
    }
    .input-container label{
    	position:absolute;
    	top:0px;
    	left:0px;
    	font-size:16px;
    	color:#000;	
        pointer-event:none;
    	transition: all 0.5s ease-in-out;
    }
    .input-container input{ 
      border:0;
      border-bottom:1px solid #555;  
      background:transparent;
      width:100%;
      padding:8px 0 5px 0;
      font-size:16px;
      color:#000;
    }
    .input-container input:focus{ 
     border:none;	
     outline:none;
     border-bottom:1px solid #e74c3c;	
    }
    .btn{
    	color:#fff;
    	background-color:#e74c3c;
    	outline: none;
        border: 0;
        color: #fff;
    	padding:10px 20px;
    	text-transform:uppercase;
    	margin-top:50px;
    	border-radius:2px;
    	cursor:pointer;
    	position:relative;
    }
    /*.btn:after{
    	content:"";
    	position:absolute;
    	background:rgba(0,0,0,0.50);
    	top:0;
    	right:0;
    	width:100%;
    	height:100%;
    }*/
    .input-container input:focus ~ label,
    .input-container input:valid ~ label{
    	top:-12px;
    	font-size:12px;
    	
    }
    
    
    
    
    @media screen and (max-width: 600px) {
           table {
               width:100%;
           }
           thead {
               display: none;
           }
           tr:nth-of-type(2n) {
               background-color: inherit;
           }
           tr td:first-child {
               background: #f0f0f0;
               font-weight:bold;
               font-size:1.3em;
           }
           tbody td {
               display: block;
               text-align:center;
           }
           tbody td:before {
               content: attr(data-th);
               display: block;
               text-align:center;
           }
    }
    
    @media screen and (max-width: 320px) {
         table {
           display: block;
           overflow-y: auto;
         }
    }
    
            table {
          border-collapse: collapse;
          width: 100%;
          border: 1px solid #ddd;
        }
        
        th, td {
          text-align: left;
          padding: 16px;
        }
        
        
        
    button{
        width: 270px;
        height: 80px;
        border: none;
        outline: none;
        background: #2f2f2f;
        color: #fff;
        font-size: 22px;
        border-radius: 40px;
        text-align: center;
        box-shadow: 0 6px 20px -5px rgba(0,0,0,0.4);
        overflow: hidden;
        cursor: pointer;
    }
      
  </style>
  <body>
      
    <?php 
        $attributes = array("class" => "form-horizontal", "id" => "loginform", "name" => "loginform");
        echo form_open("api/Tarjetas/view2", $attributes);
    ?>
    
    <table border="1">
        <tr>
            <td colspan="4"><h1 style="text-align: center;">Seleccione su tarjeta</h1></td>
        </tr>
        <tr>
            <td colspan="2">
                <div class="input-container">
                    <input type="text" id="txtCedula" name="txtCedula" required=""/>
                    <label>Ingrese la cedula:</label>		
                </div>
            </td>
        
            <td colspan="2">
                <div class="input-container">
                    <input type="text" id="txtNombre" name="txtNombre" required=""/>
                    <label>Ingrese el nombre:</label>		
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="container">
                    <input type="radio" id="tar" name="tar" value="1" />
                    <label for="dessert-1">
                      <img src="https://educacion.coopsac.fin.ec/assets/img/disenio1.jpg" />
                    </label>
                </div>
            </td>
            
            <td>
                <div class="container">
                    <input type="radio" id="tar" name="tar" value="2" />
                    <label for="dessert-2">
                      <img src="https://educacion.coopsac.fin.ec/assets/img/disenio2.jpg" />
                    </label>
                </div>
            </td>
            
            <td>
                <div class="container">
                    <input type="radio" id="tar" name="tar" value="3" />
                    <label for="dessert-3">
                      <img src="https://educacion.coopsac.fin.ec/assets/img/disenio3.jpg" />
                    </label>
                </div>
            </td>
            
            <td>
                <div class="container">
                    <input type="radio" id="tar" name="tar" value="4" />
                    <label for="dessert-4">
                      <img src="https://educacion.coopsac.fin.ec/assets/img/disenio4.jpg" />
                    </label>
                </div>
            </td>
        </tr>
        <tr>
            <td colspan="4">
                <button id="btn">
                    <p id="btnText">Generar</p>
                </button>
            </td>
        </tr>
    </table>
    
    <?php echo form_close(); ?>
    
  </body>
</html>