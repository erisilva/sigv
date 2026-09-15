<?php

namespace App\Http\Controllers;

use App\Models\Classificacao;
use App\Models\Perpage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Log;

class ClassificacaoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('classificacao-index');

        if (request()->has('perpage')) {
            session(['perPage' => request('perpage')]);
        }

        return view('classificacaos.index', [
            'classificacaos' => Classificacao::orderBy('descricao', 'asc')->paginate(session('perPage', '5'))->withPath(env('APP_URL', null) . '/classificacaos'),
            'perpages' => Perpage::orderBy('valor')->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('classificacao-create');

        return view('classificacaos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('classificacao-create');

        $classificacao = $request->validate([
            'descricao' => 'required|max:200',
        ]);

        $new_classificacao = Classificacao::create($classificacao);

        // LOG
        Log::create([
            'model_id' => $new_classificacao->id,
            'model' => 'Classificacao',
            'action' => 'store',
            'changes' => json_encode($new_classificacao),
            'user_id' => auth()->id(),
        ]);

        return redirect(route('classificacaos.edit', $new_classificacao->id))->with('message','Classificação criada com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Classificacao $classificacao)
    {
        $this->authorize('classificacao-show');

        return view('classificacaos.show', compact('classificacao'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Classificacao $classificacao)
    {
        $this->authorize('classificacao-edit');

        return view('classificacaos.edit', compact('classificacao'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Classificacao $classificacao)
    {
        $this->authorize('classificacao-edit');

        $input = $request->validate([
            'descricao' => 'required|max:200',
        ]);

        $classificacao->update($input);

        // LOG
        Log::create([
            'model_id' => $classificacao->id,
            'model' => 'Classificacao',
            'action' => 'update',
            'changes' => json_encode($classificacao->getChanges()),
            'user_id' => auth()->id(),
        ]);

        return redirect(route('classificacaos.edit', $classificacao->id))->with('message','Classificação atualizada com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Classificacao $classificacao)
    {
        $this->authorize('classificacao-delete');

        if ($classificacao->id == 1) {
            return redirect(route('classificacaos.index'))->with('message', 'Esta classificação não pode ser excluída!');
        }

        $classificacao->delete();

        // LOG
        Log::create([
            'model_id' => $classificacao->id,
            'model' => 'Classificacao',
            'action' => 'destroy',
            'changes' => json_encode($classificacao),
            'user_id' => auth()->id(),
        ]);

        return redirect(route('classificacaos.index'))->with('message','Classificação excluída com sucesso!');
    }

    /**
     * Export CSV
     */
    public function exportcsv(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $this->authorize('classificacao-export');

        $headers = [
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0'
            ,
            'Content-type' => 'text/csv; charset=UTF-8'
            ,
            'Content-Disposition' => 'attachment; filename=Classificacoes_' . date("Y-m-d H:i:s") . '.csv'
            ,
            'Expires' => '0'
            ,
            'Pragma' => 'public'
        ];

        $classificacoes = Classificacao::select('descricao')->orderBy('descricao', 'asc');

        $list = $classificacoes->get()->toArray();

        # converte os objetos para uma array
        $list = json_decode(json_encode($list), true);

        # add headers for each column in the CSV download
        array_unshift($list, array_keys($list[0]));

        $callback = function () use ($list) {
            $FH = fopen('php://output', 'w');
            fputs($FH, chr(0xEF) . chr(0xBB) . chr(0xBF));
            foreach ($list as $row) {
                fputcsv($FH, $row, ',');
            }
            fclose($FH);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Export the specified resource to PDF.
     */
    public function exportpdf(): \Illuminate\Http\Response
    {
        $this->authorize('classificacao-export');

        return Pdf::loadView('classificacaos.report', [
            'dataset' => Classificacao::orderBy('descricao', 'asc')->get()
        ])->download('Classificacaos_' . date("Y-m-d H:i:s") . '.pdf');
    }
}

