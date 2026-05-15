<?php
defined('BASEPATH') OR exit('no acceso al codigo');
class Vehiculos extends CI_Controller{
    public function __construct(){
        parent::__construct();
        $this->load->model('Vehiculo_model');
        $this->load->library('form_validation');

    }
    public function index(){
       $data['vehiculos']=$this->Vehiculo_model->get_all();
       $this->load->view('/vehiculos/index',$data);
    }
    public function crear(){
        $this->load->view('vehiculos/form');
    }
    public function guardar(){
        $this->form_validation->set_rules('marca','Marca','required');
        $this->form_validation->set_rules('modelo','Modelo','required');
        $this->form_validation->set_rules('placa','Placa','required');
        $this->form_validation->set_rules('anio_fabricacion','Anio_fabricacion','required|numeric');
        if($this->form_validation->run()==FALSE){
            $this->load->view('vehiculos/form');
        }else{
            $data=[
                'marca'=>$this->input->post('marca'),
                'modelo'=>$this->input->post('modelo'),
                'placa'=>$this->input->post('placa'),
                'anio_fabricacion'=>$this->input->post('anio_fabricacion'),
            ];
            $this->Vehiculo_model->crear($data);
            redirect('vehiculos');
        }
        
    }
    public function editar($id){
            $data['vehiculo']=$this->Vehiculo_model->get_by_id($id);
            $this->load->view('vehiculos/form',$data);
    }
    public function actualizar($id){
        $this->form_validation->set_rules('marca','Marca','required');
        $this->form_validation->set_rules('modelo','Modelo','required');
        $this->form_validation->set_rules('placa','Placa','required');
        $this->form_validation->set_rules('anio_fabricacion','Anio_fabricacion','required|numeric');
        if($this->form_validation->run()==FALSE){
            $data['vehiculo']=$this->Vehiculo_model->get_by_id($id);
            $this->load->view('vehiculos/form',$data);     
        }else{
            $data=[
                'marca'=>$this->input->post('marca'),
                'modelo'=>$this->input->post('modelo'),
                'placa'=>$this->input->post('placa'),
                'anio_fabricacion'=>$this->input->post('anio_fabricacion'),
            ];
            $this->Vehiculo_model->actualizar($id,$data);
            redirect('vehiculos');
            

        }

    }
    public function eliminar($id){
        $this->Vehiculo_model->eliminar($id);
        redirect('vehiculos');
    }

}
?>