<?php

namespace App\Http\Controllers;

use App\Comment;
use App\Traits\ApiResponser;
use Illuminate\Http\Request;
use Illuminate\Http\Response;



class CommentController extends Controller
{

    use ApiResponser;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }
        /**
            * Retorna lista de Comentarios.
            * @return Illuminate\Http\Response
            */
        public function index(){


            $comments = Comment::all();
            return $this->successResponse($comments);
        }

        /**
            * Crea una instancia de un Comentario.
            * @return Illuminate\Http\Response
            */
        public function store(Request $request)
            {
        $rules = [
            'content' => 'required|max:1000',
            'review_id' => 'required|integer|min:1',
            'user_id' => 'required|integer|min:1',
            'parent_id' => 'nullable|integer|min:1',
        ];

        $this->validate($request, $rules);

        $comment = Comment::create($request->all());

        return $this->successResponse($comment, Response::HTTP_CREATED);
        }

            /**
            * Retornar un Comentario Específico.
            * @return Illuminate\Http\Response
            */
        public function show($comment){

            $comment = Comment::findOrFail($comment);

            return $this->successResponse($comment);


        }

            /**
            * Actualizar información del Comentario.
            * @return Illuminate\Http\Response
            */
        public function update(Request $request,$comment){

            $rules = [
            'content' => 'max:1000',
            'review_id' => 'integer|min:1',
            'user_id' => 'integer|min:1',
            'parent_id' => 'nullable|integer|min:1',
        ];

        $this->validate($request, $rules);

        $comment = Comment::findOrFail($comment);

        $comment->fill($request->all());

        if ($comment->isClean()) {
            return $this->errorResponse('Al menos un atributo debe modificar', Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $comment->save();

        return $this->successResponse($comment);


        }

            /**
            * Eliminar un Comentario.
            * @return Illuminate\Http\Response
            */
        public function destroy($comment){

            $comment = Comment::findOrFail($comment);

            $comment->delete();

            return $this->successResponse($comment);


        }
}
