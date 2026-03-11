<?php

namespace App\Http\Controllers;

use App\Models\Justificativa;
use App\Models\Perpage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Log;

class JustificativaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('justificativa-index');

        if (request()->has('perpage')) {
            session(['perPage' => request('perpage')]);
        }

        return view('justificativas.index', [
            'justificativas' => Justificativa::orderBy('descricao', 'asc')->paginate(session('perPage', '5'))->withPath(env('APP_URL', null) . '/justificativas'),
            'perpages' => Perpage::orderBy('valor')->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('justificativa-create');

        return view('justificativas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('justificativa-create');

        $justificativa = $request->validate([
            'descricao' => 'required|max:200',
        ]);

        $new_justificativa = Justificativa::create($justificativa);

        // LOG
        Log::create([
            'model_id' => $new_justificativa->id,
            'model' => 'Justificativa',
            'action' => 'store',
            'changes' => json_encode($new_justificativa),
            'user_id' => auth()->id(),
        ]);

        return redirect(route('justificativas.edit', $new_justificativa->id))->with('message','Justificativa criada com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Justificativa $justificativa)
    {
        $this->authorize('justificativa-show');

        return view('justificativas.show', compact('justificativa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Justificativa $justificativa)
    {
        $this->authorize('justificativa-edit');

        return view('justificativas.edit', compact('justificativa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Justificativa $justificativa)
    {
        $this->authorize('justificativa-edit');

        $input = $request->validate([
            'descricao' => 'required|max:200',
        ]);

        $justificativa->update($input);

        // LOG
        Log::create([
            'model_id' => $justificativa->id,
            'model' => 'Justificativa',
            'action' => 'update',
            'changes' => json_encode($justificativa->getChanges()),
            'user_id' => auth()->id(),
        ]);

        return redirect(route('justificativas.edit', $justificativa->id))->with('message','Justificativa atualizada com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Justificativa $justificativa)
    {
        $this->authorize('justificativa-delete');

        $justificativa->delete();

        // LOG
        Log::create([
            'model_id' => $justificativa->id,
            'model' => 'Justificativa',
            'action' => 'destroy',
            'changes' => json_encode($justificativa),
            'user_id' => auth()->id(),
        ]);

        return redirect(route('justificativas.index'))->with('message','Justificativa excluída com sucesso!');
    }

    /**
     * Export CSV
     */
    public function exportcsv(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $this->authorize('justificativa-export');

        $headers = [
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0'
            ,
            'Content-type' => 'text/csv; charset=UTF-8'
            ,
            'Content-Disposition' => 'attachment; filename=Justificativas_' . date("Y-m-d H:i:s") . '.csv'
            ,
            'Expires' => '0'
            ,
            'Pragma' => 'public'
        ];

        $justificativas = Justificativa::select('descricao')->orderBy('descricao', 'asc');

        $list = $justificativas->get()->toArray();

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
        $this->authorize('justificativa-export');

        return Pdf::loadView('justificativas.report', [
            'dataset' => Justificativa::orderBy('descricao', 'asc')->get()
        ])->download('Justificativas_' . date("Y-m-d H:i:s") . '.pdf');
    }
}
