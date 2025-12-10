<?php
// clase Principal
class Usuarios {  
	private $id;
    private $usuario;
    private $password;
    private $email;    

    public function __construct($vid,$vusuario, $vclave,$vemail) {
        $this->id = $vid;
        $this->email=$vemail;
        $this->usuario = $vusuario;
        $this->password = $vclave;
    }
    
    public function __destruct(){
		// destruir objetos
	}
	
	//metodos get / set   
    public function get_id() {
        return $this->id;
    
    }
    public function get_email() {
        return $this->email;
    }
    public function get_usuario() {
        return $this->usuario;
    }
    public function get_password() {
        return $this->password;
    }
    
	//metodos get / set   
    public function set_id($p) {
        $this->dni=$p;
    }

    public function set_email($p) {
        $this->email=$p;
    }

    public function set_usuario($u) {
        $this->usuario=$u;
    }
    public function set_password($p) {
        $this->password=$p;
    }

}
?>