<?php

namespace Database\Seeders;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        $users   = User::whereHas('role', fn ($q) => $q->where('name', 'user'))->pluck('id')->toArray();
        $staff   = User::whereHas('role', fn ($q) => $q->whereIn('name', ['staff', 'admin']))->pluck('id')->toArray();

        // Fallback in case roles aren't seeded yet
        $users = $users ?: User::pluck('id')->toArray();
        $staff = $staff ?: User::pluck('id')->toArray();

        $tickets = [
            [
                'title'    => 'PC ne démarre plus (écran noir)',
                'content'  => "Mon ordinateur affiche un écran noir au démarrage depuis ce matin. J'ai essayé de redémarrer plusieurs fois sans succès.",
                'category' => 'hardware',
                'status'   => 'ongoing',
                'handled'  => true,
            ],
            [
                'title'    => 'Impossible de se connecter au VPN',
                'content'  => "Le VPN de l'entreprise refuse ma connexion depuis hier. Le message d'erreur indique 'authentication failed'.",
                'category' => 'network',
                'status'   => 'active',
                'handled'  => false,
            ],
            [
                'title'    => 'Erreur lors de l\'installation de Photoshop',
                'content'  => "L'installateur s'arrête à 60% avec le code d'erreur 1603. J'ai déjà essayé de désinstaller et réinstaller.",
                'category' => 'software',
                'status'   => 'ongoing',
                'handled'  => true,
            ],
            [
                'title'    => 'Facture en double sur mon compte',
                'content'  => "J'ai reçu deux factures identiques ce mois-ci pour le même service. Merci de vérifier et de corriger.",
                'category' => 'money',
                'status'   => 'active',
                'handled'  => false,
            ],
            [
                'title'    => 'Écran qui scintille par intermittence',
                'content'  => "Mon écran externe scintille toutes les quelques minutes, surtout quand je déplace des fenêtres.",
                'category' => 'hardware',
                'status'   => 'invalid',
                'handled'  => true,
            ],
            [
                'title'    => 'Demande de remboursement matériel défectueux',
                'content'  => "La souris fournie il y a deux semaines ne fonctionne plus correctement, le clic droit ne répond pas.",
                'category' => 'money',
                'status'   => 'resolved',
                'handled'  => true,
            ],
            [
                'title'    => 'Wifi instable dans la salle de réunion B',
                'content'  => "La connexion wifi se déconnecte régulièrement dans la salle B, ce qui perturbe les visioconférences.",
                'category' => 'network',
                'status'   => 'ongoing',
                'handled'  => true,
            ],
            [
                'title'    => 'Mise à jour Windows bloquée',
                'content'  => "La mise à jour Windows reste bloquée à 45% depuis plus de trois heures. Impossible d'éteindre le poste.",
                'category' => 'software',
                'status'   => 'archived',
                'handled'  => true,
            ],
            [
                'title'    => 'Demande d\'accès à un dossier partagé',
                'content'  => "Je n'ai plus accès au dossier partagé 'Comptabilité' depuis le changement d'équipe la semaine dernière.",
                'category' => 'misc',
                'status'   => 'active',
                'handled'  => false,
            ],
            [
                'title'    => 'Clavier avec des touches qui ne répondent plus',
                'content'  => "Les touches A, S et D de mon clavier ne fonctionnent plus depuis ce matin, rendant le travail impossible.",
                'category' => 'hardware',
                'status'   => 'cancelled',
                'handled'  => true,
            ],
        ];

        foreach ($tickets as $t) {
            Ticket::create([
                'title'       => $t['title'],
                'content'     => $t['content'],
                'category_id' => category_id($t['category']),
                'status_id'   => status_id($t['status']),
                'created_by'  => $users[array_rand($users)],
                'handled_by'  => $t['handled'] ? $staff[array_rand($staff)] : null,
                'email'       => fake()->boolean(50) ? fake()->safeEmail() : null,
            ]);
        }
    }
}