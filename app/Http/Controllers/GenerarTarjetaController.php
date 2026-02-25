<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Codedge\Fpdf\Fpdf\Fpdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Models\Tarjeta;

class GenerarTarjetaController extends Controller 
{
    protected $fpdf;
 
    public function __construct()
    {
        $this->fpdf = new Fpdf;
    }

    function index()
    {

        $this->load->view('vprueba', $data);
    }
    
    public function pre()
    {

        return view("vtarjetas");
       // $this->load->view('vtarjetas', $data);
    }
    
    public function pre2()
    {
        $this->load->view('vtarjetas', $data);
    }
    
    public function view(Request $request){
        
        
        //$this->load->model('mapi');
         
         $cedula = $request->txtCedula;
         $nombre = $request->txtNombre;
         $tar = $request->tar;
         $image = "";
		 $rev = "";
        
 
         switch ($tar) {
             case 1:
                 $image = public_path().'/'."sac1244.jpg";
                 $rev = public_path().'/'."sac1245.jpg";
                 break;
             case 2:
                 $image = public_path().'/'."sac1246.jpg";
                 $rev = public_path().'/'."sac1247.jpg";
                 break;
          
          
         }
 
       
         
       
           
           
         /**$this->pdf=new Fpdf('L','mm',array(86,55));
                                                  
       
         $_cedula=sha1($cedula);
         
         $qr= $this->generate_qrcode("COFFEESAC:-)".$_cedula.":-)".$_aux,$cedula);
         return $qr;*/
 
         $this->fpdf->SetFont('Arial', '', 10);
         $this->fpdf->SetDisplayMode('real','continuous');  
         $this->fpdf->AddPage("L", ['86', '55']);
    
         //$this->fpdf->AddPage();
         $this->fpdf->SetMargins(0,0,0);
         
         $this->fpdf->Image($image, 0, 0, 86, 0, 'JPG');
         
         $this->fpdf->AddPage("L", ['86', '55']);
         $this->fpdf->SetMargins(0,0,0);
 
      
         //$this->fpdf->SetTextColor(255,255,0);
         //$this->fpdf->Cell(0, 0, 'Hello World!');
         //$this->fpdf->Cell(20,20,'Your Shipping',0,1); 
         $this->fpdf->Image($rev, 0, 0, 86, 0, 'JPG');
         
         
         //$this->fpdf->SetFont('Helvetica','R',10);
         $this->fpdf->SetXY(0,0);
         //$this->fpdf->RotatedText(21,46,utf8_decode($nombre),0); 
         $_cedulaEncriptada =sha1($cedula);     
         $_codigoEncriptado = '';

         $ultimaTarjeta = Tarjeta::latest()->first();
         if(isset($ultimaTarjeta)){
                $_codigoEncriptado =sha1( ($ultimaTarjeta->id + 1));
         }
        
         $tarjeta = new Tarjeta();
         $tarjeta->cedula = $cedula;
         $tarjeta->nombre = $nombre;
         $tarjeta->codigo = $_codigoEncriptado;
         $tarjeta->created_at =  date('Y-m-d H:i:s');
         $tarjeta->save();
        
         
         QrCode::format('png')->size(300)->margin(1)->generate('COFFEESAC:-)'.$_cedulaEncriptada.':-)'.$_codigoEncriptado,public_path().'/'.$cedula.'.png'); 
        
        $this->fpdf->Image(public_path().'/'.$cedula.'.png', 21, 17, 24, 0, 'PNG');
       
         $this->fpdf->Text(21,46,utf8_decode($nombre));
        $this->fpdf->Output();
 
 
         exit;
 
       
         
         
     }
    public function view_(Request $request){
        
        
       //$this->load->model('mapi');
        
        $cedula = $request->txtCedula;
        $nombre = $request->txtNombre;
        $tar = $request->tar;
        $image = "";

        switch ($tar) {
            case 1:
                $image = "https://educacion.coopsac.fin.ec/assets/img/sac1244.jpg";
                $rev = "https://educacion.coopsac.fin.ec/assets/img/sac1245.jpg";
                break;
            case 2:
                $image = "https://educacion.coopsac.fin.ec/assets/img/sac1246.jpg";
                $rev = "https://educacion.coopsac.fin.ec/assets/img/sac1247.jpg";
                break;
            case 3:
                $image = "https://educacion.coopsac.fin.ec/assets/img/emi1.jpg";
                $rev = "https://educacion.coopsac.fin.ec/assets/img/sac1245.jpg";
                break;
         
        }

       
        
      
          
          
        /**$this->pdf=new Fpdf('L','mm',array(86,55));
                     							
      
        $_cedula=sha1($cedula);
        
        $qr= $this->generate_qrcode("COFFEESAC:-)".$_cedula.":-)".$_aux,$cedula);
        return $qr;*/

        $this->fpdf->SetFont('Arial', '', 10);
        $this->fpdf->SetDisplayMode('real','continuous');  
        $this->fpdf->AddPage("L", ['86', '55']);
   
        //$this->fpdf->AddPage();
        $this->fpdf->SetMargins(0,0,0);
        
        $this->fpdf->Image($image, 0, 0, 86, 0, 'JPG');
        
        $this->fpdf->AddPage("L", ['86', '55']);
        $this->fpdf->SetMargins(0,0,0);

     
        //$this->fpdf->SetTextColor(255,255,0);
        //$this->fpdf->Cell(0, 0, 'Hello World!');
        //$this->fpdf->Cell(20,20,'Your Shipping',0,1); 
        $this->fpdf->Image($rev, 0, 0, 86, 0, 'JPG');
        
        
        //$this->fpdf->SetFont('Helvetica','R',10);
        $this->fpdf->SetXY(0,0);
        //$this->fpdf->RotatedText(21,46,utf8_decode($nombre),0); 
        $_cedula=sha1($cedula);     
        $_aux = 1;
        //QrCode::format('png');
       // QrCode::size(300)->generate('https://techvblogs.com/blog/generate-qr-code-laravel-8',public_path().'/qr-code.png'); 
       //QrCode::format('png')->generate('https://techvblogs.com/blog/generate-qr-code-laravel-8',public_path().'/qr-code.png'); 

     //  return QrCode::format('png')->size(100)->generate('Make me into an QrCode!');
       QrCode::format('png')->merge('https://techvblogs.com/blog/generate-qr-code-laravel-8', .3, true)->generate('https://techvblogs.com/blog/generate-qr-code-laravel-8',public_path().'/qr-code.png');

   //     $this->fpdf->Image(public_path().'/'.$cedula.'.png', 21, 17, 24, 0, 'PNG');
       // return public_path().'/qr-code.png';
        //$qr= $this->generate_qrcode("COFFEESAC:-)".$_cedula.":-)".$_aux,$cedula);
        //return $qr;
    //$nombre = 'ALISON GUERRERO';
       
       // 
        
       // $this->pdf->Output($cedula.".pdf" , 'I' );
        
        
    }
    
    
    function generate_qrcode($data,$cedula)
	{
        /* Load QR Code Library */
        $this->load->library('ciqrcode');
        
        /* sacamos :-) */
        $ced = explode(":-)",$data);
        
        /* Data */
        $hex_data   = bin2hex($data);
        $save_name  = $cedula.'.png';

        /* QR Code File Directory Initialize */
        $dir = 'assets/media/qrcode/';
        if (!file_exists($dir)) {
            mkdir($dir, 0775, true);
        }

        /* QR Configuration  */
        $config['cacheable']    = true;
        $config['imagedir']     = $dir;
        $config['quality']      = true;
        $config['size']         = '1024';
        $config['black']        = array(255,255,255);
        $config['white']        = array(255,255,255);
        $this->ciqrcode->initialize($config);
  
        /* QR Data  */
        $params['data']     = $data;
        $params['level']    = 'L';
        $params['size']     = 10;
        $params['savename'] = FCPATH.$config['imagedir']. $save_name;
        
        $this->ciqrcode->generate($params);

        /* Return Data */
        $return = array(
            'content' => $data,
            'file'    => $dir. $save_name
        );
        return $return;
    }
    
    public function preOK()
    {
        $this->load->view('vtarjetas2', $data);
    }
    
    public function view2(){
        
        $this->load->model('mapi');
        
        $cedula = $this->input->post("txtCedula");
        $nombre = $this->input->post("txtNombre");
        $tar = $this->input->post("tar");
        $image = "";
        $id = $this->mapi->getIdTarjeta();
        $aux=$id[0]->id+1;
        
        
        
        $_aux=sha1($aux);
        
        
        $data = array(
            'cedula'=>$cedula,
            'nombre'=>utf8_decode($nombre),
            'codigo'=>$_aux,
            //'codigo'=>$aux,
            'created_at' => date('Y-m-d H:i:s')
        );
        //$this->db->insert('tarjetas', $data);
        
        switch ($tar) {
            case 1:
                $image = "https://educacion.coopsac.fin.ec/assets/img/disenio1.jpg";
                break;
            case 2:
                $image = "https://educacion.coopsac.fin.ec/assets/img/disenio2.jpg";
                break;
            case 3:
                $image = "https://educacion.coopsac.fin.ec/assets/img/disenio3.jpg";
                break;
            case 4:
                $image = "https://educacion.coopsac.fin.ec/assets/img/disenio4.jpg";
                break;
        }
          
          
        $this->pdf=new FPDF('L','mm',array(86,55));
        $this->pdf->SetDisplayMode('real','continuous');                							
        $this->pdf->AddPage();
        $this->pdf->SetMargins(0,0,0);
        
        $this->pdf->Image($image, 0, 0, 86, 0, 'JPG');
        
        $this->pdf->AddPage();
        $this->pdf->SetMargins(0,0,0);
        
        $this->pdf->Image('https://educacion.coopsac.fin.ec/assets/img/reverso1.jpg', 0, 0, 86, 0, 'JPG');
        
        //$this->pdf->Cell(98,98,"",1,1,'C',0);
        $this->pdf->SetFont('Helvetica','R',10);
        $this->pdf->SetXY(0,0);
        $this->pdf->RotatedText(21,46,utf8_decode($nombre),0);
        $_cedula=sha1($cedula);
        //$qr= $this->generate_qrcode("COFFEESAC:-)".$cedula.":-)".$_aux);
        $qr= $this->generate_qrcode2("COFFEESAC:-)".$_cedula.":-)".$_aux,$cedula);
        
        $this->pdf->Image('https://educacion.coopsac.fin.ec/assets/media/qrcode/'.$cedula.'.png', 21, 17, 24, 0, 'PNG');
        
        $this->pdf->Image('https://educacion.coopsac.fin.ec/assets/img/LogoSACBorde.png', 31, 28, 4, 3, 'PNG');
        
        $this->pdf->Output($cedula.".pdf" , 'I' );
        
        //$this->load->view('vprueba', $data);
    }
    
    
    function generate_qrcode2($data,$cedula)
	{
        /* Load QR Code Library */
        $this->load->library('ciqrcode');
        
        /* sacamos :-) */
        $ced = explode(":-)",$data);
        
        /* Data */
        $hex_data   = bin2hex($data);
        $save_name  = $cedula.'.png';

        /* QR Code File Directory Initialize */
        $dir = 'assets/media/qrcode/';
        if (!file_exists($dir)) {
            mkdir($dir, 0775, true);
        }

        /* QR Configuration  */
        $config['cacheable']    = true;
        $config['imagedir']     = $dir;
        $config['quality']      = true;
        $config['size']         = '1024';
        $config['black']        = array(255,255,255);
        $config['white']        = array(255,255,255);
        $this->ciqrcode->initialize($config);
  
        /* QR Data  */
        $params['data']     = $data;
        $params['level']    = 'L';
        $params['size']     = 10;
        $params['savename'] = FCPATH.$config['imagedir']. $save_name;
        
        $this->ciqrcode->generate($params);

        /* Return Data */
        $return = array(
            'content' => $data,
            'file'    => $dir. $save_name
        );
        return $return;
    }
    
    
}
