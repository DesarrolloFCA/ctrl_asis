<?php
class dt_apex_proyecto extends toba_datos_tabla
{
        static function get_descripciones()
        {

                $sql = "SELECT proyecto, descripcion_corta
                        FROM desarrollo.apex_proyecto
                        WHERE proyecto in ('ctrl_asis','comision')";
                return toba::db('toba')->consultar($sql);
        }

}
?>