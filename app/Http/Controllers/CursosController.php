<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Curso;
use App\CursoDivision;
use App\CursoEspecialidad;
use App\CursoModalidad;
use App\CursoNumero;
use App\Materia;
use App\Nota; 

class CursosController extends Controller
{
    public function getCursos(){
        //Obtiene cursos completos con todos sus atributos
        $cursos=Curso::select('*')->orderBy('curso')->get();
        if(count($cursos)==0){  
            $data=array(
                'message'=>'No se encontraron cursos',
                'status'=>'error'
            );
        }else{
            $data=array(
                'cursos'=>$cursos,
                'status'=>'success'
            );
        }
        return response()->json($data,200);
    }
    public function getNroCursos(){
        //Obtiene los número de cursos
        $nroCursos=CursoNumero::select('*')->get();
        if(count($nroCursos)==0){
            $data=array(
                'message'=>'No se encontraron números de cursos',
                'status'=>'error'
            );
        }else{
            $data=array(
                'nroCursos'=>$nroCursos,
                'status'=>'success'
            );
        }
        return response()->json($data,200);
    }

    public function getDivisiones(){
        //Obtiene la división del curso, A,B,C
        $divisiones=CursoDivision::select('*')->get(); 
        if(count($divisiones)==0){
            $data=array(
                'message'=>'No se encontraron divisiones',
                'status'=>'error'
            );
        }else{
            $data=array(
                'divisiones'=>$divisiones,
                'status'=>'success'
            );
        }
        return response()->json($data,200);
    }

    public function getEspecialidades(){
        //Obtiene las especialidades. 
        $especialidades=CursoEspecialidad::select('*')->get();
        if(count($especialidades)==0){
            $data=array(
                'message'=>'No se encontraron divisiones',
                'status'=>'error'
            );
        }else{
            $data=array(
                'especialidades'=>$especialidades,
                'status'=>'success'
            );
        }
        return response()->json($data,200);
    }

    public function getModalidad(){
        //Obtiene la modalidad, adolescentes, adultos, etc..
        $modalidad=CursoModalidad::select('*')->get();
        if(count($modalidad)==0){
            $data=array(
                'message'=>'No se econtraron modalidades',
                'status'=>'error'
            );     
        }else{
            $data=array(
                'modalidad'=>$modalidad,
                'status'=>'success'
            );
        }
        return response()->json($data,200);
    }

    public function saveCurso(Request $request){
        $json=$request->input('json',null);
        $params=json_decode($json);
        $curso=new Curso();
        $curso->curso=$params->curso;
        $curso->division=$params->division;
        $curso->especialidad=$params->especialidad;
        $curso->modalidad=$params->modalidad;
        $curso->semipresencial=$params->semipresencial;
        $repetido=Curso::select('*')
                    ->where('curso',$params->curso)
                    ->where('division',$params->division)
                    ->get();
        if(count($repetido)==0){
            $curso->save();
            $data=array(
                'message'=>'Curso creado exitosamente',
                'status'=>'success'
            );
        }else{
            $data=array(
                'message'=>'Ya existe un curso '.$params->curso.' Division '.$params->division,
                'status'=>'error'
            );
        }
    
        return response()->json($data,200);
    }


    public  function updateCurso(Request $request,$id){
        $json=$request->input('json',null);
        $params=json_decode($json);
        //Controlar si el curso no existe....
        /*
        Armar el arreglo para actualizar
        $update->curso=$params->curso;
        $update->division=$params->division;
        $update->especialidad=$params->especialidad;
        $update->modalidad=$params->modalidad;
        $update->semipresencial=$params->semipresencial;
        */
        $curso=Curso::select('*')->where('id',$id)->update($update);

       // dd($curso);
        $data=array(
            'curso'=>$curso,
            'status'=>'success'
        );
        return response()->json($data,200);
    }

    public  function getCurso($curso, $division){
        $curso=$curso.'°';
        $curso=Curso::select('*')->where('curso',$curso)->where('division',$division)->get();
        if(count($curso)==0){
            $data=array(
                'message'=>'Curso Inexistente',
                'status'=>'error'
            );
        }else{
            $data=array(
                'curso'=>$curso,
                'status'=>'success'
            );
        }

        return response()->json($data,200);
    }

    public  function getCursoById($id){
        $curso=Curso::select('*')->where('id',$id)->get();
        if(count($curso)==0){
            $data=array(
                'message'=>'Curso Inexistente',
                'status'=>'error'
            );
        }else{
            $data=array(
                'curso'=>$curso,
                'status'=>'success'
            );
        }

        return response()->json($data,200);
    }

    public function deleteCurso($id){
        $curso=Curso::select('*')->where('id',$id)->delete();
        $data=array(
            'message'=>'Curso eliminado',
            'status'=>'success'
        );
        return response()->json($data,200);
    }


    public function materiasPorCurso($id){
        $materias=Materia::select('*')->where('id_curso',$id)->get();
        $data=array(
            'materias'=>$materias,
            'status'=>'success'
        );
        return response()->json($data,200);
    }



    

}
