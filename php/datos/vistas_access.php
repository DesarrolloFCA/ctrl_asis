<?php
//ini_set('memory_limit','4096M');
class vistas_access extends toba_datos_relacion
{

	/*
	En SQL server, las tablas comienzan con dbo. 

	CHECKINOUT.USERID   =>  USERINFO.USERID 
							USERINFO.Badgenumb => Numero con el que se identifican: legajo,dni,etc.
							USERINFO.name      => 
							USERINFO.privilege => 3 admin, 0 noraml
	CHECKINOUT.CHECKTIME => marca format dd/mm/aaaa hh:mm:ss a.m.
	CHECKINOUT.CHECKTYPE => I O #Error
	CHECKINOUT.VERIFYCODE => 1,3,15????
	CHECKINOUT.SENSORID  => NO es Sensor (Dispositivo > Dispositivo)
	CHECKINOUT.LOGID     => acc_monitor_log.ID
							acc_monitor_log.device_id => Machines.ID => id del despositivo reloj
															Machines.MachineAlias => Nombre descriptivo
															Machines.area_id=> personnel_area.id
																			personnel_area.areaid (35)
																			personnel_area.areaname (C.I.C.U.N.C)
	*/

	static function get_vista_access($filtro=array())
	{
		$where = array();
		
		if (isset($filtro['fecha'])) {
			//$where[] = " CONVERT(varchar(10), C.CHECKTIME, 120) = '".$filtro['fecha']."'";
			$where[] = "fecha = '" .$filtro['fecha']."'"; 
		}

	
		if (isset($filtro['fecha_desde'])) {
				list($y,$m,$d)=explode("-",$filtro['fecha_desde']); //2011-03-31
				$fecha_desde = $y."-".$m."-".$d;
				$where[] = "CONVERT(varchar(10), C.CHECKTIME, 120) >= ".quote($fecha_desde);
		}
		if (isset($filtro['fecha_hasta'])) {
				list($y,$m,$d)=explode("-",$filtro['fecha_hasta']); //2011-03-31
				$fecha_hasta = $y."-".$m."-".$d; //." 23:59:59";
				$where[] = "CONVERT(varchar(10), C.CHECKTIME, 120) <= ".quote($fecha_hasta);
		}

		if (isset($filtro['badgenumber'])) {
			//$where[] = "U.Badgenumber = ".quote($filtro['badgenumber']);
			
			$where[] = "legajo = ".quote($filtro['badgenumber']);
		}        
		$sql = "SELECT *, 'access' as basedatos from reloj.vm_pres_aus_jus";
	
		if (count($where)>0) {
			$sql = sql_concatenar_where($sql, $where);
		} 

		//-------------------------------------------
	
		$result = toba::db('ctrl_asis')->consultar($sql);
		$array=$result;
		
		return $array;

	}

	static function get_CHECKINOUT($filtro=array())
	{
		// access --------------------------------------------------
		if (!isset($filtro['basedatos']) or $filtro['basedatos']=='access') { 

		$where = array();

		if (isset($filtro['fecha'])) {
			//$where[] = " CONVERT(varchar(10), C.CHECKTIME, 120) = '".$filtro['fecha']."'";
			$where[] = "fecha = '" .$filtro['fecha']."'"; 
		}

		
		if (isset($filtro['fecha_desde'])) {
				list($y,$m,$d)=explode("-",$filtro['fecha_desde']); //2011-03-31
				$fecha_desde = $y."-".$m."-".$d;
				$where[] = "CONVERT(varchar(10), C.CHECKTIME, 120) >= ".quote($fecha_desde);
		}
		if (isset($filtro['fecha_hasta'])) {
				list($y,$m,$d)=explode("-",$filtro['fecha_hasta']); //2011-03-31
				$fecha_hasta = $y."-".$m."-".$d; //." 23:59:59";
				$where[] = "CONVERT(varchar(10), C.CHECKTIME, 120) <= ".quote($fecha_hasta);
		}

		if (isset($filtro['badgenumber'])) {
			//$where[] = "U.Badgenumber = ".quote($filtro['badgenumber']);
			$where[] = "legajo = ".quote($filtro['badgenumber']);
		}        

		
		$sql = "SELECT *, 'access' as basedatos from reloj.vm_pres_aus_jus";

		if (count($where)>0) {
			$sql = sql_concatenar_where($sql, $where);
		} 
		$result = toba::db('ctrl_asis')->consultar($sql);
		$array=$result;
		}

		//------------SQL HANDER--------------

		
		return $array;

	}

	function get_marcas($filtro=array()){
		
		$filtro['sin_errores'] = true;
		$array = $this->get_CHECKINOUT($filtro);
		$datos = array();
		

/*if($filtro['badgenumber']=='17995'){

	foreach($array as $row){
		if($row['fecha'] == '2017-04-04'){
			
			//break;
		}
	}
}*/


		if(count($array)>0){ 
			
			$cont = 0;
			
			
			//if($filtro['badgenumber']=='28983'){
			
				//logica sin entrada y salida ------------------------------------------------------
				$resto_entrada = 0; //0 impar, 1 par  
				foreach($array as $key=>$row){
				
				//	if ($key%2==$resto_entrada){ //Entrada

							//set entrada
							$datos[$cont]= array(
								'marca_id'    => $row['LOGID'],
									#'legajo'    => $row['Badgenumber'],
								'badgenumber' => $row['Badgenumber'],
								'fecha'       => $row['fecha'],
								'entrada'     => $row['hora_entrada'],
								'salida'    => $row['hora_salida'],
								'basedatos_i' => $row['basedatos'],
								'reloj_i'     => $row['device_id']
								);

				//	}else{ //Salida

					
						    
					}  


				
				//---------------------------------------------------------------------------------
			
			/*}else{

				//logica de entrada y salida ------------------------------------------------------
				foreach($array as $key=>$row){

					switch ($row['CHECKTYPE']) {
						case 'E': //Entrada hander
						case 'I': //Entrada access
						case '1': //Entrada interna access


							//si la marca anterior es entrada, la ponemos como salida
							#if($row['basedatos'] == 'hander'){
								$key_anterior = $key -1;
								if($array[$key_anterior]['USERID'] == $row['USERID'] and 
									($array[$key_anterior]['CHECKTYPE'] == 'E' 
									or $array[$key_anterior]['CHECKTYPE'] == 'I' 
									or $array[$key_anterior]['CHECKTYPE'] == '1' ) ){ 
									$datos[$cont]['basedatos_o'] = $row['basedatos'];
									$datos[$cont]['reloj_o'] = $row['device_id'];
									$datos[$cont]['fecha']   = $row['fecha'];
									$datos[$cont]['salida']  = substr($row['CHECKTIME'],11,8);                               
									$cont++;

									break;
								}                            
							#}

							//set entrada
							$datos[$cont]= array(
								'marca_id'    => $row['LOGID'],
									#'legajo'    => $row['Badgenumber'],
								'badgenumber' => $row['Badgenumber'],
								'fecha'       => $row['fecha'],
								'entrada'     => substr($row['CHECKTIME'],11,8),
									#'salida'    =>,
								'basedatos_i' => $row['basedatos'],
								'reloj_i'     => $row['device_id']
								);

							break;
						
						case 'S': //Salida hander
						case 'O': //Salida access
						case '0': //Salida interna access
							$datos[$cont]['basedatos_o'] = $row['basedatos'];
							$datos[$cont]['reloj_o'] = $row['device_id'];
							$datos[$cont]['fecha']   = $row['fecha'];
							$datos[$cont]['salida']  = substr($row['CHECKTIME'],11,8);
							$cont++;

							break;

						case '#Error':
						default:

							break;           
					}

				}
				//---------------------------------------------------------------------------------

			}*/




		}
		
		//-----------------------
		if(isset($filtro['calcular_horas']) and count($datos) > 0){
			foreach($datos as $key=>$dato){
				$datos[$key]['horas']     = $this->restar_horas($dato['entrada'],$dato['salida']);
			}
		}
		
		return $datos;
	}


	static function get_lista_gral($legajo,$filtro){
		
		
		$fecha_ini = $filtro['fecha_desde'];
		$fecha_fin = $filtro ['fecha_hasta'];
		for($i=0;$i<count($legajo);$i++){
			$leg = $legajo[$i];
			if ($i == 0){
				$list= 'legajo in ( '. $leg ;

			} else{
				$list = $list . ', ' .$leg;

			}
			
		}
		$list = $list. ')';
		
		$where[]= $list;
		$where1[] =$list;
		
		$where[]= "fecha BETWEEN "."'$fecha_ini'"." AND "." '$fecha_fin'";
		$where1[] = "fecha_inicio_licencia <= "." '$fecha_fin'";
		// Suma horas y promedio de cada agente
		$sql = "SELECT  legajo,
    			COUNT(*) AS cuenta,
    			SUM(horas_requeridad) AS horas_requeridas_prom,
    			SUM(horas_trabajadas) AS horas_totales,
    			AVG(horas_trabajadas) AS horas_promedio
				FROM (
    					SELECT DISTINCT legajo, fecha, horas_requeridad, horas_trabajadas
    					FROM reloj.vm_detalle_pres
					) AS sub
				GROUP BY legajo
				ORDER BY legajo";
		$sql= sql_concatenar_where($sql, $where);
		// Cuenta ausente justificados, presentes y ausentes
		
		$horas=  toba::db('ctrl_asis')->consultar($sql); 
		

		
		$sql = "SELECT  distinct cuil, legajo, ayn nombre_completo, agrupamiento , categoria, nombre_catedra, escalafon,caracter,
    	COUNT(CASE WHEN estado = 'Ausente' THEN 1 END) AS injustificados,
    	COUNT(CASE WHEN estado = 'Presente' THEN 1 END) AS presentes,
    	COUNT(CASE WHEN estado = 'Ausente Justificado' THEN 1 END) AS partes,
		COUNT(CASE WHEN estado = 'Asuente Justicado Sanidad' THEN 1 END) AS partes_sanidad
		FROM reloj.vm_detalle_pres
		GROUP BY legajo, ayn, agrupamiento, categoria, nombre_catedra,cuil,escalafon,caracter";
		$sql= sql_concatenar_where($sql, $where);
		$condicion = toba::db('ctrl_asis')->consultar($sql); 
		
		
		for ($i=0;$i<count($condicion);$i++){
			for ($j=0;$j<count($horas);$j++){
				
				if ($condicion[$i]['legajo']== $horas[$j]['legajo']){
					
					$condicion[$i]['horas_requeridas_prom']= $horas[$j]['horas_requeridas_prom'];
					$condicion[$i]['horas_totales']= $horas[$j]['horas_totales'];
					$condicion[$i]['horas_promedio']= $horas[$j]['horas_promedio'];
								

				}
			}
		
			if(!isset($condicion[$i]['horas_totales'])){
				$condicion[$i]['horas_totales']= '00:00:00';
				$condicion[$i]['horas_promedio']= '00:00:00';
			}
		}
		
		unset($item); 
		//ei_arbol($condicion);
		/*$sql1 = "SELECT distinct
			legajo, 
			fecha_inicio_licencia,
			dias
			
		FROM
			sanidad.parte as t_p    
			
		where estado = 'C'";
		$sql1= sql_concatenar_where($sql1, $where1);
		$sanidad = toba::db('mapuche')->consultar($sql1);
		
			$fechaInicioFiltro = new DateTime($fecha_ini);
			$fechaFinFiltro = new DateTime($fecha_fin);
			foreach ($sanidad as $item) {
				// Convertir fecha de inicio a objeto DateTime
				$fechaInicio = new DateTime($item['fecha_inicio_licencia']);
				
				// Crear fechas de vigencia, un día a la vez
				for ($i = 0; $i < $item['dias']; $i++) {
					$fechaVigencia = clone $fechaInicio;
					$fechaVigencia->modify("+{$i} days");
					$fechaVigenciaStr = $fechaVigencia->format('Y-m-d');
					
					// Filtrar según las fechas proporcionadas
					if ($fechaVigencia >= $fechaInicioFiltro && $fechaVigencia <= $fechaFinFiltro) {
						$resultado[] = [
							'legajo' => $item['legajo'],
							'fecha_vigencia' => $fechaVigenciaStr
						];
					}
				}
			}
			
			
			for ($i=0;$i<count($condicion);$i++){
				$parte_sanidad = 0;
				for ($j=0;$j<count($resultado);$j++){
					if($condicion[$i]['legajo']==$resultado[$j]['legajo']){
						$parte_sanidad ++;
					}
					
				}

				$condicion[$i]['partes_sanidad'] = $parte_sanidad;
				$condicion[$i]['injustificados'] = $condicion[$i]['injustificados'] - $parte_sanidad;
				if($condicion[$i]['injustificados'] < 0){
					$condicion[$i]['injustificados'] =   $parte_sanidad - $condicion[$i]['injustificados'];
					$condicion[$i]['injustificados'] = 0;
				}
				$condicion[$i]['justificados']= $condicion[$i]['justificados'] + $condicion[$i]['parte_sanidad'];
			}*/
			$sql= "SELECT legajo, cod_depcia_destino FROM reloj.adscripcion
			where cod_depcia_destino <> '04' and (fecha_fin >= "." '$fecha_fin'"." or fecha_fin is null)";
			$adsc= toba::db('ctrl_asis')->consultar($sql);
			for ($i=0;$i<count($condicion);$i++){
				$condicion[$i]['cod_depcia_destino']= 'No';
				for($j=0;$j<count($adsc);$j++){
					if ($condicion[$i]['legajo']== $ads[$j]['legajo']){
						$condicion[$i]['cod_depcia_destino']= $adsc[$j]['cod_depcia_destino'];

					}
				}
			}
		//	ei_arbol($condicion);
			return $condicion;

		

	}
	
	static function get_lista_gral_mod ($horas,$leg,$filtro){
		
		if (empty($horas)) {
			return $horas;
		}
		
		$fecha_ini = $filtro['fecha_desde'];
		$fecha_fin = $filtro ['fecha_hasta'];
		$list = 'legajo in (';
		for($i=0;$i<count($horas);$i++){
			$lega = $horas[$i]['legajo'];
			if ($i==0){
				$list =$list . $lega;
			}else {
			$list = $list . ', ' .$lega;
			}
			
		}	
		
		
		$list = $list. ')';
	//	ei_arbol($list);
		
		//Suma y promedio Permisos Horario
		
		$sql ="SELECT count(*) cantidad,legajo FROM reloj.permisos_horarios
					WHERE (auto_aut = true or aut_sup = true) 
					AND fecha between '". $fecha_ini ."' AND '".$fecha_fin .
					"' AND $list 
					group by legajo
					Union
					Select count(*) cantidad, legajo fecha from reloj.parte
					where id_motivo = 58
					and fecha_inicio_licencia between '". $fecha_ini ."' AND '".$fecha_fin .
					"' AND $list
					group by legajo"
					 ;
		$permiso = toba::db('ctrl_asis')->consultar($sql);
		
		
		for($i=0;$i<count($horas);$i++){
			for($j=0; $j< count($permiso);$j++){
				if ($horas[$i]['legajo'] == $permiso[$j]['legajo']){
					$horas_ori= $horas[$i]['horas_totales'];
					list($hora,$min,$seg)= array_map('intval', array_pad(explode(':', (string)$horas_ori), 3, 0));
					
					$horas_totales = $hora + ((int)$permiso[$j]['cantidad']* 3); 
					$horas[$i]['horas_totales'] = sprintf("%02d:%02d:%02d",$horas_totales,$min,$seg);
					$horas[$i]['partes'] = $horas[$i]['partes'] + 0.5;
					if ($horas[$i]['presentes'] > 0) {
						$promedio_totales = (($horas_totales*60)+$min) / $horas[$i]['presentes'];
					}
				//	$horas_promedio = intdiv($promedio_totales,60);
				//	$minutos_promedio = $promedio_totales % 60; 
				//	$segundos_promedio = 0;
				//	$horas[$i]['horas_promedio'] = sprintf("%02d:%02d:%02d",$horas_promedio,$minutos_promedio,$segundos_promedio);
					$horas[$i]['partes'] =$horas[$i]['partes'] -  $permiso[$j]['cantidad'];

				}
			}
		}
		//Sumas y promedios de horas que contengan no hayan marcado una sola vez en el dia
		$sql = "SELECT DISTINCT legajo, fecha, horas_requeridad, hora_entrada
		 from reloj.vm_detalle_pres
		 where fecha between '". $fecha_ini ."' AND '".$fecha_fin .
			"' AND hora_entrada = hora_salida
			AND hora_entrada  is not null
			AND $list";
		
		$marca = toba::db('ctrl_asis')->consultar($sql);	
		
		for($i=0;$i<count($horas);$i++){
			for($j=0; $j< count($marca);$j++){
				if ($horas[$i]['legajo'] == $marca[$j]['legajo']){
					
					$horas_ori= $horas[$i]['horas_totales'];
					list($hora,$min,$seg)= array_map('intval', array_pad(explode(':', (string)$horas_ori), 3, 0));
					$hora_requerida = $marca[$j]['horas_requeridad'];
					list($hr,$mn,$se) = array_map('intval', array_pad(explode(':', (string)$hora_requerida), 3, 0));
					$min_trab = (($hora+$hr)*60) + ($min +$mn);
					$horas_trab = intdiv($min_trab,60);
					$minutos_trab = $min_trab%60;
					$horas_totales =sprintf("%02d:%02d:%02d",$horas_trab,$minutos_trab,$seg);
					$horas[$i]['horas_totales'] =$horas_totales;
					if ($horas[$i]['presentes'] > 0) {
						$promedio_totales = (int) round($min_trab / $horas[$i]['presentes']);
						$horas_promedio = intdiv($promedio_totales,60);
						$minutos_promedio = $promedio_totales % 60;
						$segundos_promedio = 0;
						$horas[$i]['horas_promedio'] = sprintf("%02d:%02d:%02d",$horas_promedio,$minutos_promedio,$segundos_promedio);
					}
				}
			}
		}
		// Suma y promedio de horas de ausentes justificados con parte
			for ($i=0;$i<count($horas); $i++){
				
					$justificados = $horas[$i]['partes'] ;
								
					if ($justificados > 0) {
						list($hora,$min,$seg)= array_map('intval', array_pad(explode(':', (string)$horas[$i]['horas_totales']), 3, 0));
						$hora_requerida = $horas[$i]['horas_requeridas_prom'];
						list($hr,$mn,$se) = array_map('intval', array_pad(explode(':', (string)$hora_requerida), 3, 0));
						$min_req = ($horas[$i]['laborables'] > 0) ? (($hr * 60 +$mn) / $horas[$i]['laborables']) : 0;
						$minutos_real = ($min_req * $justificados);
						$minutos_real = (int) round(($hora*60)+$min + $minutos_real);
						$hora_real = intdiv($minutos_real,60);
						$min_real = $minutos_real%60;
						$horas[$i]['horas_totales'] =sprintf("%02d:%02d:%02d",$hora_real,$min_real,$seg);
						$dias_computables = $horas[$i]['presentes'] + $justificados;
						if ($dias_computables > 0) {
							$prom = (int) round($minutos_real / $dias_computables);
							$horas_trab = intdiv($prom,60);
							$minutos_trab = $prom%60;
							$horas[$i]['horas_promedio'] = sprintf("%02d:%02d:%02d",$horas_trab,$minutos_trab,0);
						}
					}
			}

		return $horas;


	}
	/*static function get_dispositivo($id_dispositivo)
	{

		$conn = odbc_connect("access","sa","reloj2015" );

		$sql = "SELECT M.ID as id_dispositivo,
		M.MachineAlias,
		M.area_id,
		A.areaid, A.areaid as cod_depcia, 
		A.areaname
		FROM Machines as M, personnel_area as A
		WHERE A.id = M.area_id 
		AND A.areaid = '$id_dispositivo'"; 

		$result=odbc_exec($conn,$sql);

		while ($row = odbc_fetch_array($result)) {
			$array = $row;
		}
		return $array; 
	}*/

	static function get_dispositivos_dependencia($cod_depcia)
	{
		$sql = "SELECT M.ID as id_dispositivo,
		M.MachineAlias,
		M.area_id,
		A.areaid,
		A.areaname
		FROM Machines as M, personnel_area as A
		WHERE A.id = M.area_id 
			AND A.areaid= '$cod_depcia'"; 

		//-------------------------------------------
		$conf_access = file_get_contents('../php/datos/conf_access.txt');
		list($UID,$PWD,$DB,$HOST)=explode(',',$conf_access); //UID:sa,PWD:CitReloj2015,DB:access,HOST:CIT-RELOJ\ASISTENCIA
		$connectionInfo = array( "UID"=>$UID, "PWD"=>$PWD, "Database"=>$DB);
		$conn = sqlsrv_connect($HOST, $connectionInfo);

		if( $conn === false ){
		echo "456: No es posible conectarse al servidor.</br>";
		die( print_r( sqlsrv_errors(), true));
		}

		$result = sqlsrv_query($conn,$sql);
		
		if( $result === false ){
		echo "Error al ejecutar consulta.</br>";
		die( print_r( sqlsrv_errors(), true));
		}

		while ($row = sqlsrv_fetch_array($result)) {
			$array[] = $row;
		}

		sqlsrv_free_stmt($result);
		sqlsrv_close($conn);
		//-------------------------------------------

		return $array;

	}


	function sumar_horas($hora1,$hora2)
	{
		list($h1,$m1,$s1)  = array_map('intval', array_pad(explode(":", (string)$hora1), 3, 0));
		list($h2,$m2,$s2)  = array_map('intval', array_pad(explode(":", (string)$hora2), 3, 0));

		$horas = $h1 + $h2;
		$minutos = $m1 + $m2;

		if($minutos >= 60){ 
			$horas = $horas + 1;
			$minutos = $minutos - 60;
		}

		if($minutos < 10){ 
			$minutos = "0".$minutos;
		}

		return "$horas:$minutos";
	}

	function restar_horas($horaini,$horafin)
	{
		/*$horai=substr($horaini,0,2);
		$mini=substr($horaini,3,2);
		$segi=substr($horaini,6,2);
		
		$horaf=substr($horafin,0,2);
		$minf=substr($horafin,3,2);
		$segf=substr($horafin,6,2);
		*/
		$horai = (int) substr($horaini, 0, 2);
    	$mini  = (int) substr($horaini, 3, 2);
    
    	$horaf = (int) substr($horafin, 0, 2);
   		$minf  = (int) substr($horafin, 3, 2);
		$ini=((($horai*60)*60)+($mini*60)+$segi);
		$fin=((($horaf*60)*60)+($minf*60)+$segf);
		
		$dif=$fin-$ini;
		
		$difh=floor($dif/3600);
		$difm=floor(($dif-($difh*3600))/60);
		$difs=$dif-($difm*60)-($difh*3600);
		
		return date("H:i",mktime($difh,$difm,$difs));
	}

	function dividir_horas($horas_dividendo,$divisor)
	{
		
		/*$hora=substr($horas_dividendo,0,2);
		$min=substr($horas_dividendo,3,2);
		$seg=substr($horas_dividendo,6,2);*/

		list($hora,$min,$seg)  = explode(":", $horas_dividendo);
		$seg = 0;
		$hora = (int) $hora;
   		$min  = (int) $min;
    	$seg  = (int) $seg;

		$dividendo=((($hora*60)*60)+($min*60)+$seg); //a segundos

		$resultado = $dividendo / $divisor; //res en segundos

		$resultadoh=floor($resultado/3600);
		$resultadom=floor(($resultado-($resultadoh*3600))/60);
		$resultados=$resultado-($resultadom*60)-($resultadoh*3600);

		return date("H:i",mktime($resultadoh,$resultadom,$resultados));

	}

	//-----------------------------------------------------------------------------------------
	//-----------------------------------------------------------------------------------------
	//-----------------------------------------------------------------------------------------

	function get_lista_resumen($personas, $filtro=array())
	{
		$total = 0;
		
		$agentes =$personas;
			
		$fecha_desde = $filtro['fecha_desde'];
		$fecha_hasta = $filtro['fecha_hasta'];
		//if ($fecha_desde <> $fecha_hasta){
		//$feriados = toba::tabla('conf_feriados')->get_listado($filtro);
		//$feriados = toba::tabla('conf_feriados')->suma_feriados($filtro);
		//$cantidad_feriado = 3;
		//$cantidad_feriado = count($feriados);
		
		/*for($i=0;$i<$cantidad_feriado;$i++){
			$fechaferiado = strtotime($feriados[$i]['fecha']);
			$feriados[$i]['fecha']= date("Y-m-d", $fechaferiado);

		}*/
			
		
			if (isset($filtro['basedatos'])) {
				$filtro_marca['basedatos'] = $filtro['basedatos'];
			}

			if(count($agentes)>0){
			/*
			Bucle por agente, para calcular presentismo, y razones de los ausentes
			*/
			
				foreach($agentes as $key=>$agente){

				//seteamos valores en cero
					if(file_exists('fotos/'.$agente['dni'].'.jpg')){
						$agentes[$key]['foto']      = '<img style="width: 50px; height: 50px; border-radius: 100px; -moz-border-radius: 100px; -webkit-border-radius: 100px; -khtml-border-radius: 100px;" src="fotos/'.$agente['dni'].'.jpg">';
					}else{
						$agentes[$key]['foto']      = '<img style="width: 50px; height: 50px; border-radius: 100px; -moz-border-radius: 100px; -webkit-border-radius: 100px; -khtml-border-radius: 100px;" src="fotos/unnamed.png">';   
					}

					$agentes[$key]['nombre_completo'] = $agente['apellido'].', '.$agente['nombre'];


				//setemos adscripciones
					$sql = "SELECT legajo, cod_depcia_origen, fecha_inicio, cod_depcia_destino 
						FROM reloj.adscripcion 
						WHERE legajo = '".$agente['legajo']."' 
						AND fecha_inicio <= '".date("Y-m-d")."' 
						AND fecha_fin is null";
					$adscripciones =  toba::db('ctrl_asis')->consultar($sql); 
					if(count($adscripciones)>0){
						$agentes[$key]['cod_depcia_destino'] = $adscripciones[0]['cod_depcia_destino'];
					}

				//------------------------------------------------------------------
					$agentes[$key]['fecha_ini']         = null;
					$agentes[$key]['fecha_desde']       = null;

					$agentes[$key]['laborables']        = 0;
					$agentes[$key]['feriados']          = 0;
					$agentes[$key]['presentes']         = 0;
					$agentes[$key]['ausentes']          = 0;
					$agentes[$key]['justificados']      = 0;
					$agentes[$key]['injustificados']    = 0;
					$agentes[$key]['partes']            = 0;
					$agentes[$key]['partes_sanidad']    = 0;

					$agentes[$key]['horas_totales']     = 0;
					$agentes[$key]['horas_promedio']      = 0;

					unset($array_marcas);
					$array_marcas = array();
					$contador_marcas = 0;
					
					$jornada = toba::tabla('conf_jornada')->get_jornada_agente($agente['legajo']);
					
					$filtro_marca['calcular_horas']     = true;

					if (empty($jornada['fecha_ini'])) { //si no tiene jornada, asignamos jornada predetermianda
						$jornada['fecha_ini']  = $fecha_desde;
						$jornada['normal']     = 1;
						$jornada['h1']         = "08:00:00";
						$jornada['h2']         = "14:00:00";
					}

					$fecha_desde_local = $fecha_desde;
					$fecha_hasta_local = $fecha_hasta;

				//--------------------------------------------------------------------------------------------
				//--------------------------------------------------------------------------------------------
				//reviso fecha desde 
					if($fecha_desde < $jornada['fecha_ini']){
						$fecha_desde_local = $jornada['fecha_ini'];
					}
				//reviso fecha hasta 
					if(!empty($jornada['fecha_fin']) and $fecha_hasta > $jornada['fecha_fin']){
						$fecha_hasta_local = $jornada['fecha_fin'];
					}elseif($fecha_hasta > date("Y-m-d")){ 
						$fecha_hasta_local = date("Y-m-d");
					}                   

				//recorremos todos los dias entre fecha_desde y fecha_hasta
					
					$fechaInicio = strtotime($fecha_desde_local);
					$fechaFin    = strtotime($fecha_hasta_local);
					$agrupamiento = $agentes[$key]['escalafon'];
					
					for($i=$fechaInicio; $i<=$fechaFin; $i+=86400){

					$dia = date("Y-m-d", $i);
					
					$v= toba::tabla('conf_feriados')->hay_feriado($dia,$agrupamiento);
					
					if ($v <> 0 ) {

						$agentes[$key]['feriados']++;
					
				

					
					//if ($cantidad_feriado < 0 ) {	
					//	for ($i=0; $i< $cantidad_feriado; $i++){
							

					///		if ($feriados[$i]['fecha'] == $dia and ($feriados[$i]['agrupamiento'] == $agrupamiento or $feriados[$i]['agrupamiento']=='Todos'  ) ) {	
						
					//			$agentes[$key]['feriados']++;
					//		}
					//	}
						/*if ($feriados['fecha'] == $dia ) {	
						
						$agentes[$key]['feriados']++;*/

						
					}else{

						$datos_dia = getdate($i);

						switch ($datos_dia['wday']) { //0 (para Domingo) hasta 6 (para Sábado)
							
							case 1: //lunes

								if($jornada['normal']==1 or $jornada['lunes']==1 ) {
									$this->calculo_dia ('lunes', 'lunes', $key, $agentes, $array_marcas, $contador_marcas, $dia, $filtro_marca);
								}
								break;

							case 2: //martes

								if($jornada['normal']==1 or $jornada['martes']==1 ) {
									$this->calculo_dia ('martes', 'martes', $key, $agentes, $array_marcas, $contador_marcas, $dia, $filtro_marca);
								}
								break;

							case 3: //miercoles

								if($jornada['normal']==1 or $jornada['miercoles']==1 ) {
									$this->calculo_dia ('miercoles', 'miercoles', $key, $agentes, $array_marcas, $contador_marcas, $dia, $filtro_marca);
								}
								break;

							case 4: //jueves

								if($jornada['normal']==1 or $jornada['jueves']==1 ) {
									$this->calculo_dia ('jueves', 'jueves', $key, $agentes, $array_marcas, $contador_marcas, $dia, $filtro_marca);
								}
								break;

							case 5: //viernes

								if($jornada['normal']==1 or $jornada['viernes']==1 ) {
									$this->calculo_dia ('viernes', 'viernes', $key, $agentes, $array_marcas, $contador_marcas, $dia, $filtro_marca);
								}
								break;

							case 6: //sabado

								if($jornada['sabado']==1) {
									$this->calculo_dia ('sabado', 'sabado', $key, $agentes, $array_marcas, $contador_marcas, $dia, $filtro_marca);
								}
								break;

							case 0: //domingo

								if($jornada['domingo']==1) {
									$this->calculo_dia ('domingo', 'domingo', $key, $agentes, $array_marcas, $contador_marcas, $dia, $filtro_marca);
								}
								break;

						}//fin switch

					}//fin no es feriado
					//$cantidad_feriado = -1;
				}//fin recorremos todos los dias entre fecha_desde y fecha_hasta
			

				//Recorremos array de marcas para agregar casos especiales -------------------------------- 
				$horas_totales = 0;
				$prom_acum     = 0;      
				
				if(count($array_marcas)>0){

					foreach ($array_marcas as $m => $marca) {
						
						if($marca['descripcion'] == 'Presente'){

							//agregamos horarios que falten, con vista en rojo
							if(!empty($marca['entrada']) and empty($marca['salida']) ) { //tiene solo la entrada

								//si la marca siguiente solo tiene salida, esta bien; sino ponemos la entrada salida con el mismo horario de la entrada
								$m_siguiente = $m+1;
								if(!empty($array_marcas[$m_siguiente]['entrada']) or ( empty($array_marcas[$m_siguiente]['entrada']) and empty($array_marcas[$m_siguiente]['salida']) ) ) { 
									$array_marcas[$m]['salida']     = $marca['entrada'];
								}


							}elseif(empty($marca['entrada']) and !empty($marca['salida']) ) { //tiene solo la salida

								//si la marca anterior solo tiene entrada, esta bien; sino ponemos la entrada actual con el mismo horario de la salida
								$m_anterior = $m-1;
								if(!empty($array_marcas[$m_anterior]['salida']) or ( empty($array_marcas[$m_anterior]['entrada']) and empty($array_marcas[$m_anterior]['salida']) ) ) { 
									$array_marcas[$m]['entrada']     = $marca['salida'];
								}

							}
							// hora de entrada
							if ($fechaInicio == $fechaFin){
								$hora_entrada = $array_marcas[$m]['entrada'];
								$hora_salida =  $array_marcas[$m]['salida'];
							} else {
							 $hora_entrada = '';
							}
							
							//calculamos horas 
							$horas         = $this->restar_horas($array_marcas[$m]['entrada'],$array_marcas[$m]['salida']);
							$horas_totales = $this->sumar_horas($horas,$horas_totales);
							$prom_acum = $this->dividir_horas($horas_totales,$marca['contador_marcas']);//dividendo,divisor    

						}elseif($marca['descripcion'] == 'Ausente'){
							$hora_entrada = null;
							$hora_salida = null;
							$prom_acum = $this->dividir_horas($horas_totales,$marca['contador_marcas']);//dividendo,divisor    

						}
					}
				        
				}

				//-----------------------------------------------------------------------------------------------
				$agentes[$key]['fecha_desde']       = $fecha_desde;
				$agentes[$key]['fecha_hasta']       = $fecha_hasta;
				$dias = (strtotime($fecha_desde)-strtotime($fecha_hasta))/86400;
				$dias = abs($dias);
				$dias =floor($dias)+1 - $agentes[$key]['feriados'];
				$agentes[$key]['entrada'] = $hora_entrada;
				$agentes[$key]['salida'] = $hora_salida;
				
			
				if ($agentes[$key]['escalafon']== 'DOCE'){
					switch ($agentes[$key]['horas_requeridas_prom']){
						case 2: 
						$horas_diarias= '01:24';
						break;	
						case 4 : 
						$horas_diarias= '02:48';
						break;	
						case 40:
						$horas_diarias = '05:36';
						break;
					}
				} else if ($agentes[$key]['escalafon']== 'NODO'){
						$horas_diarias = '06:00';

				}
				
				$agentes[$key]['horas_requeridas_prom'] = $this->calculo_horas_req($horas_diarias,$dias);
				if($agentes[$key]['laborables'] > 0){

					$agentes[$key]['horas_totales']       = $horas_totales;
					$agentes[$key]['horas_promedio']      = $prom_acum;
				}else{
					$agentes[$key]['horas_promedio']      = '0:00:00';
				}
			
				//if($agentes[$key]['horas_promedio'] < $agentes[$key]['horas_requeridas_prom']){ //dif negativa

					//$desviacion_horario = $this->restar_horas($agentes[$key]['horas_promedio'],$agentes[$key]['horas_requeridas_prom']);

				//	$entero_desviacion  = str_replace(':', '', $desviacion_horario);

					/* if((int)$entero_desviacion > 30){
						$agentes[$key]['desviacion_horario']    = "<p style='background-color: #DD4B39; color:#FFFFFF; padding: 2px;'>$desviacion_horario</p>";
					}else{
						$agentes[$key]['desviacion_horario']    = "<p style='background-color: #f39c12; color:#FFFFFF; padding: 2px;'>$desviacion_horario</p>";
					}*/

				//}else{ //dif positiva
					$desviacion_horario =  $this->restar_horas($agentes[$key]['horas_requeridas_prom'],$agentes[$key]['horas_promedio']);
					$agentes[$key]['desviacion_horario']    = $desviacion_horario;
			//	}
				
				//--------------------------------------------------------------------------------------------
				//--------------------------------------------------------------------------------------------

			}//fin bucle agentes
		
		}

		//} else
		
		/*if (isset($filtro['con_marcas']) and $filtro['con_marcas']==1) {
			$array = array();
			if(count($agentes)>0){
				foreach ($agentes as $key => $value) {
					if($value['horas_totales']>0){
						$array[]=$value;
		
				}
			}
			return $array;
		}*/
				
	if ( $filtro['fecha_desde'] ==	$filtro['fecha_hasta']) {
					
					if ($filtro['marcas']== 0) {
				 //ausentes
				//$h = $this->s__datos;
			
					$personas = array_filter( $agentes, function( $agentes ) {
					return ( $agentes['presentes']== 0);
					});
					
					} elseif ($filtro['marcas'] == 1) {
					
					$personas = array_filter( $agentes, function( $agentes ) {
					
					return ( $agentes['presentes']== 1);
					});
				
					} else {
					$personas =$agentes;
					}
				
				}
				else {	
				$personas= $agentes;
				}
			
		//$personas['total']= count($personas);

		return $personas;
		//return $agentes;
	}


	function calculo_dia ($dia_ref, $dia_leyenda, $key, &$agentes, &$array_marcas, &$contador_marcas, $dia, $filtro_marca)
	{
		
		$agente = $agentes[$key];
		//------------------------
		
		
		$agentes[$key]['laborables']++;
						
		$id_parte = toba::tabla('parte')->tiene_parte($agente['legajo'], $dia);
		$id_parte_sanidad = toba::tabla('parte')->tiene_parte_sanidad($agente['legajo'], $dia);
		$info_complementaria = toba::tabla('info_complementaria')->tiene_info_complementaria($agente['legajo'], $dia);                  
		$hay_feriado= toba::tabla('conf_feriados')->dia_feriado($dia);
		
 
		if($id_parte_sanidad > 0){  
			
			$agentes[$key]['partes_sanidad']++;
			
			$agentes[$key]['ausentes']++; 
			$agentes[$key]['justificados']++;

			$array_marcas[] = array(
				'legajo'    => $agente['legajo'],
				'fecha'        => $dia,
				'dia'       => $dia_leyenda,
				'descripcion'  => 'Parte' # sanidad '.$parte['id_parte'].': '.$parte['motivo']
					);
			}elseif (isset($hay_feriado)){
					
					if ($hay_feriado == 'Todos'){
						$agentes[$key]['feriados']++;
						$agentes[$key]['laborables']--;	
					} elseif ($agentes[$key]['escalafon'] == 'NODO'and $hay_feriado == 'Personal de Apoyo'){
						$agentes[$key]['feriados']++;
						$agentes[$key]['laborables']--;	
					} elseif ($agentes[$key]['escalafon'] <> 'NODO'and $hay_feriado == 'Docentes'){
						$agentes[$key]['feriados']++;
						$agentes[$key]['laborables']--;	
					}else {
						$filtro_marca['badgenumber'] = $agente['legajo']; // NOTA: podriamos pasar legajo o dni, segun se use el badgenumber en los relojes
						$filtro_marca['fecha']       = $dia; 
					
						$marcas = $this->get_marcas($filtro_marca);
			
						if(count($marcas)>0){
				
							$contador_marcas++;

							foreach($marcas as $marca){
								$marca['contador_marcas'] = $contador_marcas;
								$marca['dia'] = $dia_leyenda;
								$marca['descripcion'] = 'Presente';
								$array_marcas[] = $marca;
							}

						$agentes[$key]['presentes']++;
					}
				}
		
		}elseif($id_parte > 0){ 
			$agentes[$key]['partes']++; 

			$parte = toba::tabla('parte')->get_parte($id_parte);
			
			if($parte['id_motivo'] == 28){ // Permisos excepcionales, muestra las marcas pero no las cuenta

				//---------------------------------------------------------------
				//---------------------------------------------------------------

				$filtro_marca['badgenumber'] = $agente['legajo']; 
				$filtro_marca['fecha']       = $dia;                                    

				$marcas = $this->get_marcas($filtro_marca);
				
				if(count($marcas)>0){
					
					#$contador_marcas++;

					foreach($marcas as $marca){
						$marca['contador_marcas'] = $contador_marcas;
						$marca['dia'] = $dia_leyenda;
						$marca['descripcion'] = 'Parte '.$parte['id_parte'].': '.$parte['motivo'].' (#'.$parte['id_motivo'].')';

						$array_marcas[] = $marca;
					}

					$agentes[$key]['ausentes']++; //$agente['presentes']++;
					$agentes[$key]['justificados']++;

				
					

				}else{
					$agentes[$key]['ausentes']++;
					$agentes[$key]['injustificados']++;

					$contador_marcas++;
					$array_marcas[] = array(
						'legajo'    => $agente['legajo'],
						'fecha'        => $dia,
						'dia'       => $dia_leyenda,
						'descripcion'  =>'Ausente'
						#,'contador_marcas' =>$contador_marcas
						#,'prom_acum' => $this->dep('access')->dividir_horas($horas_totales,$contador_marcas)
							); 

				}

				//---------------------------------------------------------------
				//---------------------------------------------------------------
			}else{

				$agentes[$key]['ausentes']++; //$agente['presentes']++;
				$agentes[$key]['justificados']++;
			
				$array_marcas[] = array(
					'legajo'    => $agente['legajo'],
					'fecha'        => $dia,
					'dia'       => $dia_leyenda,
					'descripcion'  => 'Parte' # '.$parte['id_parte'].': '.$parte['motivo']
						);

			}

		}elseif(!empty($info_complementaria['id_info_complementaria'])){  

			

			//seteamos marca complementaria
			$marcas[0] = array(
				'marca_id'          => 'IC'.$info_complementaria['id_info_complementaria'],
				'badgenumber'       => $info_complementaria['legajo'],
				'fecha'             => $dia,
				'entrada'           =>  substr($info_complementaria['entrada'], -8,8),
				'basedatos_i'       => '-', 
				'reloj_i'           => null,
				'basedatos_o'       => '-',
				'reloj_o'           => null,
				'salida'            =>  substr($info_complementaria['salida'], -8,8),
				'horas'             =>  $info_complementaria['horas'],
				'id_info_complementaria' => $info_complementaria['id_info_complementaria']
				);  


			//ahora es igual que las marcas normales

			$contador_marcas++;

			foreach($marcas as $marca){
				$marca['contador_marcas'] = $contador_marcas;
				$marca['dia'] = $dia_leyenda;
				$marca['descripcion'] = 'Presente';

				$array_marcas[] = $marca;
			}

			$agentes[$key]['presentes']++;


		}else{ //buscamos marcas

			$filtro_marca['badgenumber'] = $agente['legajo']; // NOTA: podriamos pasar legajo o dni, segun se use el badgenumber en los relojes
			$filtro_marca['fecha']       = $dia; 
			
			$marcas = $this->get_marcas($filtro_marca);
			
			if(count($marcas)>0){
				
				$contador_marcas++;

				foreach($marcas as $marca){
					$marca['contador_marcas'] = $contador_marcas;
					$marca['dia'] = $dia_leyenda;
					$marca['descripcion'] = 'Presente';

					$array_marcas[] = $marca;
				}

				$agentes[$key]['presentes']++;

			}else{
				$agentes[$key]['ausentes']++;
				$agentes[$key]['injustificados']++;

				$contador_marcas++;
				$array_marcas[] = array(
					'legajo'    => $agente['legajo'],
					'fecha'        => $dia,
					'dia'       => $dia_leyenda,
					'descripcion'  =>'Ausente',
					'contador_marcas' =>$contador_marcas
						#,'prom_acum' => $this->dep('access')->dividir_horas($horas_totales,$contador_marcas)
						); 

			}
		}

	}
	function calculo_horas_req ($hora_min,$dias){
		$horas_min = explode(":",$horas_diarias);
						$todo[$i]['h_min'] = $horas_min[0] +($horas_min[1]/60);

						//Horas totales ideales trabajadas
					//	ei_arbol($horas_min);
						$horas= $dias * $horas_min[0];
						
						// Calculos de minutos
						$minutos = $dias * $horas_min[1];

						while ($minutos >= 60){
							$minutos = $minutos - 60;
							$tmp ++;
						}

						$horas = $horas + $tmp;
						
						if($minutos < 10) {
							$minutos = '0'.$minutos;
						} 

						$requerido = $horas .':'.$minutos;
						return $requerido;

	}
}
?>