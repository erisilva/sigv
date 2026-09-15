<?php

namespace App\Http\Controllers;

use App\Models\Solicitacao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SolicitacaosExport;

use App\Models\Perpage;
use App\Models\Justificativa;
use App\Models\Situacao;
use App\Models\Log;
use App\Models\Classificacao;


class SolicitacaoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('solicitacao-index');

        if (request()->has('perpage')) {
            session(['perPage' => request('perpage')]);
        }

        return view('solicitacaos.index', [
            'solicitacaos' => Solicitacao::orderBy('id', 'desc')
                ->filter(request([
                    'sei',
                    'cargo',
                    'unidade',
                    'superintendencia',
                    'gestor',
                    'justificativa_id',
                    'situacao_id',
                    'resolutiva',
                    'classificacao_id',
                    'servidor_substituido',
                ]))
                ->paginate(session('perPage', '5'))
                ->appends(request(['sei', 'cargo', 'unidade', 'superintendencia', 'gestor', 'justificativa_id', 'situacao_id', 'resolutiva', 'classificacao_id', 'servidor_substituido']))
                ->withPath(env('APP_URL', null) . '/solicitacaos'),
            'justificativas' => Justificativa::orderBy('descricao')->get(),
            'situacaos' => Situacao::orderBy('descricao')->get(),
            'classificacaos' => Classificacao::orderBy('descricao')->get(),
            'perpages' => Perpage::orderBy('valor')->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('solicitacao-create');

        return view('solicitacaos.create', [
            'justificativas' => Justificativa::orderBy('descricao')->get(),
            'situacaos' => Situacao::orderBy('descricao')->get(),
            'classificacaos' => Classificacao::orderBy('descricao')->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('solicitacao-create');

        $solicitacao = $request->validate([
            'sei' => 'nullable|max:255',
            'cargo' => 'required|max:255',
            'unidade' => 'required|max:255',
            'superintendencia' => 'required|max:255',
            'gestor' => 'required|max:255',
            'justificativa_id' => 'required|exists:justificativas,id',
            'situacao_id' => 'required|exists:situacaos,id',
            'classificacao_id' => 'required|exists:classificacaos,id',
            'resolutiva' => 'nullable|max:255',
            'servidor_substituido' => 'nullable|max:255',
            'justificativa_descricao' => 'nullable|max:900'
        ]);

        $new_solicitacao = Solicitacao::create($solicitacao);

        // LOG
        Log::create([
            'model_id' => $new_solicitacao->id,
            'model' => 'Solicitacao',
            'action' => 'store',
            'changes' => json_encode($new_solicitacao),
            'user_id' => auth()->id(),
        ]);

        return redirect(route('solicitacaos.edit', $new_solicitacao->id))->with('message', 'Solicitação criada com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Solicitacao $solicitacao)
    {
        $this->authorize('solicitacao-show');

        return view('solicitacaos.show', [
            'solicitacao' => $solicitacao
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Solicitacao $solicitacao)
    {
        $this->authorize('solicitacao-edit');

        return view('solicitacaos.edit', [
            'solicitacao' => $solicitacao,
            'justificativas' => Justificativa::orderBy('descricao')->get(),
            'situacaos' => Situacao::orderBy('descricao')->get(),
            'classificacaos' => Classificacao::orderBy('descricao')->get()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Solicitacao $solicitacao)
    {
        $this->authorize('solicitacao-edit');

        $solicitacao_data = $request->validate([
            'sei' => 'nullable|max:255',
            'cargo' => 'required|max:255',
            'unidade' => 'required|max:255',
            'superintendencia' => 'required|max:255',
            'gestor' => 'required|max:255',
            'justificativa_id' => 'required|exists:justificativas,id',
            'situacao_id' => 'required|exists:situacaos,id',
            'classificacao_id' => 'required|exists:classificacaos,id',
            'resolutiva' => 'nullable|max:255',
            'servidor_substituido' => 'nullable|max:255',
            'justificativa_descricao' => 'nullable|max:900'
        ]);

        $solicitacao->update($solicitacao_data);

        // LOG
        Log::create([
            'model_id' => $solicitacao->id,
            'model' => 'Solicitacao',
            'action' => 'update',
            'changes' => json_encode($solicitacao),
            'user_id' => auth()->id(),
        ]);

        return redirect(route('solicitacaos.edit', $solicitacao->id))->with('message', 'Solicitação atualizada com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Solicitacao $solicitacao)
    {
        $this->authorize('solicitacao-delete');

        // LOG
        Log::create([
            'model_id' => $solicitacao->id,
            'model' => 'Solicitacao',
            'action' => 'delete',
            'changes' => json_encode($solicitacao),
            'user_id' => auth()->id(),
        ]);

        $solicitacao->delete();

        return redirect(route('solicitacaos.index'))->with('message', 'Solicitação deletada com sucesso!');
    }

    /**
     * Export CSV
     */
    public function exportcsv(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $this->authorize('solicitacao-export');

        $headers = [
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Content-type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename=Solicitacoes_' . date("Y-m-d H:i:s") . '.csv',
            'Expires' => '0',
            'Pragma' => 'public'
        ];

        $solicitacaos = Solicitacao::select('sei', 'cargo', 'unidade', 'superintendencia', 'gestor', 'resolutiva')
                    ->addSelect(['justificativa_descricao' => Justificativa::select('descricao')
                        ->whereColumn('justificativas.id', 'solicitacaos.justificativa_id')
                        ->limit(1)])
                    ->addSelect(['situacao_descricao' => Situacao::select('descricao')
                        ->whereColumn('situacaos.id', 'solicitacaos.situacao_id')
                        ->limit(1)])
                    ->orderBy('sei', 'asc')
                    ->filter(request([
                        'sei',
                        'cargo',
                        'unidade',
                        'superintendencia',
                        'gestor',
                        'justificativa_id',
                        'situacao_id',
                        'resolutiva',
                        'servidor_substituido',
                        'classificacao_id'
                    ]));

        $list = $solicitacaos->get()->toArray();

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
        $this->authorize('solicitacao-export');

        return Pdf::loadView('solicitacaos.report', [
            'dataset' => Solicitacao::orderBy('id', 'asc')
                        ->filter(request([
                            'sei',
                            'cargo',
                            'unidade',
                            'superintendencia',
                            'gestor',
                            'justificativa_id',
                            'situacao_id',
                            'resolutiva',
                            'servidor_substituido',
                            'classificacao_id'
                        ]))->get()
        ])->download(__('Solicitações') . '_' . date("Y-m-d H:i:s") . '.pdf');
    }

    /**
     * Export the specified resource to Excel.
     */
    public function exportxls() : \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $this->authorize('solicitacao-export');

        return Excel::download(new SolicitacaosExport(request(['sei', 'cargo', 'unidade', 'superintendencia', 'gestor', 'justificativa_id', 'situacao_id', 'resolutiva', 'servidor_substituido', 'classificacao_id'])),  'Solicitações_' .  date("Y-m-d H:i:s") . '.xlsx', \Maatwebsite\Excel\Excel::XLSX);
    }


}
