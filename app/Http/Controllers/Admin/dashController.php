<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\News;
use App\Models\User;

class dashController extends Controller
{
    //
    public function management()
    {
        $response['publicNews'] = count(News::where('status', 'publicado')->get());//número de noticias publicadas
        $response['filedNews'] = count(News::where('status', 'arquivado')->get());//número de notícias arquivadas
        $response['draftNews'] = count(News::where('status', 'rascunho')->get());//número de notícias em rascunho
        $response['premiumNews'] = count(News::where('detach', 'premium')->get());//número de notícias premium

        $response['qtdNews'] = count(News::all());//número total de notícias

        $response['publicNewsPrecent'] = number_format((100 * $response['publicNews'])/$response['qtdNews'],1);//porcentagem de notícias publicadas
        $response['filedNewsPrecent'] = number_format((100 * $response['filedNews'])/$response['qtdNews'],1);//porcentagem de notícias arquivadas
        $response['draftNewsPrecent'] = number_format((100 * $response['draftNews'])/$response['qtdNews'],1);//porcentagem de notícias em rascunho
        $response['premiumNewsPrecent'] = number_format((100 * $response['premiumNews'])/$response['qtdNews'],1);//porcentagem de notícias premium

        $response['users'] = User::paginate(5);//bucando ustilizadores

        //número de notícias por categoria
        $response['economicNews'] = count( News::whereHas('category', function ($query) {
            $query->where('name', ['Política', 'Políticas']);
        })->orderByDesc('id')->get());

        $response['economicNewsPercent'] = number_format((100 * $response['economicNews'])/$response['qtdNews'],1);//porcentagem de notícias econômicas
        $response['politicsNews'] = count(News::whereHas('category', function ($query) {
            $query->where('name', 'Política');
        })->get());

        $response['politicsNewsPercent'] = number_format((100 * $response['politicsNews'])/$response['qtdNews'],1);//porcentagem de notícias políticas
        $response['cultureNews'] = count(News::whereHas('category', function ($query) {
            $query->where('name', 'Cultura');
        })->get());

        $response['cultureNewsPercent'] = number_format((100 * $response['cultureNews'])/$response['qtdNews'],1);//porcentagem de notícias culturais
        $response['technologyNews'] = count(News::whereHas('category', function ($query) {
            $query->where('name', 'Tecnologia');
        })->get());

        $response['technologyNewsPercent'] = number_format((100 * $response['technologyNews'])/$response['qtdNews'],1);//porcentagem de notícias tecnológicas
        $response['socialNews'] = count(News::whereHas('category', function ($query) {
            $query->where('name', 'Sociedade');
        })->get());

        $response['socialNewsPercent'] = number_format((100 * $response['socialNews'])/$response['qtdNews'],1);//porcentagem de notícias sociais
        //fim número de notícias por categoria

        /* Alerts */
        $response['admin'] = Auth::user();
        $response['notifications'] = auth()->user()->notifications()->latest()->get();

        // Adiciona o usuário autor de cada notificação
        $response['notifications']->each(function ($notif) {
            if (isset($notif->data['user_id'])) {
                $notif->user = User::find($notif->data['user_id']);
            } else {
                $notif->user = null;
            }
        });          // todas
        $response['unreadNotifications'] = $response['admin']->unreadNotifications; // não lidas
        $response['unreadCount'] = auth()->user()->unreadNotifications->count();



        return view('_admin.dashboard.crm.index', $response);
    }


}
