<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\HistoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function __construct(
        private readonly HistoryService $historyService
    ) {}

    //Busca todas as categorias
    public function index(Request $request): View
    {
        $query = Category::query()->orderBy('name');

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where('name', 'like', "%{$search}%");
        }

        $status = $request->string('status')->toString();
        if (in_array($status, ['active', 'inactive'], true)) {
            $query->where('is_active', $status === 'active');
        }

        $categories = $query->paginate(15)->withQueryString();

        return view('register.categories.index-categories', compact('categories'));
    }

    //Mostra o formulário de criação de categoria
    public function create(): View
    {
        return view('register.categories.form-categories');
    }

    //Cria uma nova categoria
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $category = Category::create([
            'name' => $validated['name'],
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->historyService->recordCreated($category);

        return redirect()
            ->route('register.categories.index')
            ->with('success', 'Categoria cadastrada com sucesso.');
    }

    //Mostra o formulário de edição de categoria
    public function edit(Category $category): View
    {
        $category->load(['auditHistories.user']);

        return view('register.categories.form-categories', [
            'category' => $category,
            'histories' => $category->auditHistories,
        ]);
    }

    //Atualiza uma categoria
    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('categories', 'name')->ignore($category->id)],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $category->update([
            'name' => $validated['name'],
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->historyService->recordUpdated($category);

        return redirect()
            ->route('register.categories.index')
            ->with('success', 'Categoria atualizada com sucesso.');
    }

    //Deleta uma categoria
    public function destroy(Category $category): RedirectResponse
    {
        if ($category->tasks()->exists()) {
            return redirect()
                ->route('register.categories.edit', $category)
                ->withErrors(['name' => 'Não é possível excluir uma categoria vinculada a tarefas.']);
        }

        $this->historyService->recordDeleted($category);
        $category->delete();

        return redirect()
            ->route('register.categories.index')
            ->with('success', 'Categoria deletada com sucesso.');
    }
}
