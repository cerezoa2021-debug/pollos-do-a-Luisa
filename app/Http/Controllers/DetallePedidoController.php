<?php

namespace App\Http\Controllers;

use App\Models\DetallePedido;
use App\Models\Inventario;
use App\Models\Pedido;
use Illuminate\Http\Request;

class DetallePedidoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $detallePedidos = DetallePedido::with(['pedido', 'inventario'])->get();

        return view('detalle_pedidos.index', compact('detallePedidos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pedidos = Pedido::all();
        $inventarios = Inventario::all();

        return view('detalle_pedidos.create', compact('pedidos', 'inventarios'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'pedido_id' => 'required|exists:pedidos,id',
            'inventario_id' => 'required|exists:inventarios,id',
            'cantidad' => 'required|integer|min:1',
            'subtotal' => 'required|numeric',
        ]);

        DetallePedido::create($request->all());

        return redirect()->route('detalle-pedidos.index')
                         ->with('success', 'Detalle de pedido registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(DetallePedido $detallePedido)
    {
        return view('detalle_pedidos.show', compact('detallePedido'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DetallePedido $detallePedido)
    {
        $pedidos = Pedido::all();
        $inventarios = Inventario::all();

        return view('detalle_pedidos.edit', compact('detallePedido', 'pedidos', 'inventarios'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DetallePedido $detallePedido)
    {
        $request->validate([
            'pedido_id' => 'required|exists:pedidos,id',
            'inventario_id' => 'required|exists:inventarios,id',
            'cantidad' => 'required|integer|min:1',
            'subtotal' => 'required|numeric',
        ]);

        $detallePedido->update($request->all());

        return redirect()->route('detalle-pedidos.index')
                         ->with('success', 'Detalle de pedido actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DetallePedido $detallePedido)
    {
        $detallePedido->delete();

        return redirect()->route('detalle-pedidos.index')
                         ->with('success', 'Detalle de pedido eliminado correctamente.');
    }
}