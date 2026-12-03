<?php

declare(strict_types=1);

namespace App\Web\Controllers;
use App\DTO\TeamDTO;
use App\DTO\TeamInputDTO;
use App\Models\Team;
use Core\Controller;
use Core\Request;
use Core\ValidationException;
use App\Models\User;
use App\Models\UserTeam;


final class TeamController extends Controller
{
   

    public function index (Request $request): void 
    {
        $teams = Team::getAndCountTeam();

        $this->view('teams/index.twig', ['teams' => $teams]);
        
    }
     
    public function create (Request $request) : void 
    {
        $this->view("teams/add.twig", [
         'action' => $this->view->url('teams')
        ]);
    }
    public function store (Request $request) : void 
    {
        try {
            $input = TeamInputDTO :: fromArray($request -> all ());
        } catch (ValidationException $e) {
           $this ->session->flash('errors' , $e->errors) ;
           $this ->session->flash('odl' , $request->all()) ;
           $this ->redirect('/teams/create') ;
        }

        $name = trim($input->name);
        if ($name === '') {
           $this ->session->flash('errors' , "le nom d'equipe est oblogatoire.") ;
           $this ->session->flash('odl' , $request->all()) ;
           $this ->redirect('/teams/create') ;
        }
        $now = date ('Y-m-d H:i:s');
        $id = Team ::insert([
            'name'=>$name,
            'created_at'=>$now,
            'updated_at'=>$now,
        ]);

        $this->session->flash('success' , 'Equipe creee.');
        $this->redirect('/teams/'. $id);
    }

    public function show(Request $request): void 
    {
        $team = Team :: find((int) $request->param('id'));
        if ($team === null) {
            $this->session->flash('error', 'Equipe introuvble');
            $this->redirect('teams' );
        }
        $teamId = (int) $team ['id'];

       $users = User::getAllUsersWithTeamAndJob($teamId);

        $this->view ('teams/show.twig' ,[
            'team' => $team,
            'members'=>$this->membersForTeam ($teamId),
            'users' => $users,
        ]);
    }

     public function addMember(Request $request): void 
    {
  
        $teamId = (int) $request->param('id');
        if (Team::find($teamId) === null) {
            $this->session->flash('error', 'Equipe introuvable.');
            $this->redirect('/teams');
        }
        $userId = (int) $request->input('user_id', 0);
        if ($userId === 0 || User::find($userId) === null) {
            $this->session->flash('error', 'Utilisateur invalide.');
            $this->redirect('/teams/' . $teamId);
        }

        $exists = UserTeam::table()
            ->where('team_id', '=', $teamId)
            ->where('user_id', '=', $userId)
            ->first();
        if ($exists !== null) {
            $this->session->flash('error', 'Utilisateur déjà membre de l équipe.');
            $this->redirect('/teams/' . $teamId);
        }
        $now = time();  
        UserTeam::insert([
            'team_id' => $teamId,
            'user_id' => $userId,
            'created_at' => $now,
            'updated_at' => $now]);

        $this->session->flash('success', 'Utlisateur ajouter a l equipe.');
        $this->redirect('/teams/' . $teamId);
    }

    public function removeMember(Request $request): void 
    {
        $teamId = (int) $request->param('id');
        $userId = (int) $request->param('userId');
       

        UserTeam::table()
            ->where('team_id', '=', $teamId)
            ->where('user_id', '=', $userId)
            ->delete();

        $this->session->flash('success', 'Utilisateur retiré de l équipe.');
        $this->redirect('/teams/' . $teamId);
    }
     /**
      * @return list<array<string, mixed>>
      */

     private function membersForTeam(int $teamId): array 
     {
        return User::membersForTeam($teamId);
       
     }

} 