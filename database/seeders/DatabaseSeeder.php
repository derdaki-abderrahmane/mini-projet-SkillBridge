<?php

namespace Database\Seeders;

use App\Models\Conversation;
use App\Models\ExchangeRequest;
use App\Models\Skill;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // nom => domaine
    private const SKILLS = [
        'PHP' => 'Développement', 'Laravel' => 'Développement', 'JavaScript' => 'Développement',
        'Java' => 'Développement', 'Python' => 'Développement', 'Git' => 'Développement',
        'SQL' => 'Données', 'Excel' => 'Bureautique', 'Word' => 'Bureautique',
        'Photoshop' => 'Design', 'Design UI/UX' => 'Design', 'Figma' => 'Design',
        'Réseaux' => 'Réseaux et systèmes', 'Linux' => 'Réseaux et systèmes',
        'Cybersécurité' => 'Cybersécurité', 'Anglais' => 'Langues',
    ];

    public function run(): void
    {
        $skills = [];
        foreach (self::SKILLS as $name => $category) {
            $skills[$name] = Skill::create(['name' => $name, 'category' => $category]);
        }

        // --- Administrateur ---
        $admin = User::create([
            'name' => 'Administrateur SkillBridge', 'email' => 'admin@skillbridge.test',
            'password' => 'Admin@12345', 'role' => 'admin',
        ]);
        $admin->profile()->create(['institution' => 'ESTO Oujda', 'bio' => 'Compte administrateur de la plateforme.']);

        // --- Étudiants (mot de passe commun : Password123) ---
        $data = [
            'yassine' => ['Yassine El Amrani', 'Développement Web', 'DUT 2ème année', 'Passionné par Laravel, je cherche à améliorer mon design.',
                [['PHP', 'avance'], ['Laravel', 'intermediaire'], ['SQL', 'intermediaire']], [['Photoshop', 'debutant'], ['Design UI/UX', 'debutant']]],
            'salma' => ['Salma Benali', 'Infographie et Design', 'DUT 2ème année', 'Designer en herbe, prête à échanger mes astuces Photoshop.',
                [['Photoshop', 'avance'], ['Design UI/UX', 'avance'], ['Figma', 'intermediaire']], [['PHP', 'debutant'], ['Laravel', 'debutant']]],
            'omar' => ['Omar Haddadi', 'Informatique', 'Licence Pro', 'J\'aime automatiser avec Python et administrer des serveurs Linux.',
                [['Python', 'avance'], ['Linux', 'avance']], [['Cybersécurité', 'debutant'], ['Réseaux', 'intermediaire']]],
            'imane' => ['Imane Chraibi', 'Réseaux et Télécoms', 'Licence Pro', 'Passionnée de sécurité informatique.',
                [['Réseaux', 'avance'], ['Cybersécurité', 'intermediaire']], [['Python', 'debutant']]],
            'mehdi' => ['Mehdi Ouazzani', 'Génie Informatique', 'DUT 1ère année', 'Je code en Java et je veux me mettre au web.',
                [['Java', 'intermediaire'], ['SQL', 'debutant']], [['Laravel', 'debutant'], ['JavaScript', 'debutant']]],
            'kenza' => ['Kenza Alaoui', 'Gestion', 'DUT 2ème année', 'Excel n\'a plus de secrets pour moi !',
                [['Excel', 'avance'], ['Word', 'avance'], ['Anglais', 'intermediaire']], [['Python', 'debutant'], ['SQL', 'debutant']]],
            'anas' => ['Anas Bouzid', 'Réseaux et Systèmes', 'Licence', 'Linux et Git au quotidien.',
                [['Linux', 'intermediaire'], ['Git', 'avance']], [['Java', 'debutant']]],
            'hiba' => ['Hiba Tazi', 'Infographie', 'DUT 1ère année', 'Je dessine des interfaces et je veux apprendre à les coder.',
                [['Figma', 'avance'], ['Design UI/UX', 'intermediaire']], [['PHP', 'debutant'], ['JavaScript', 'debutant']]],
        ];

        $u = [];
        foreach ($data as $key => [$name, $field, $level, $bio, $offered, $wanted]) {
            $u[$key] = User::create(['name' => $name, 'email' => "$key@skillbridge.test", 'password' => 'Password123']);
            $u[$key]->profile()->create([
                'institution' => 'ESTO Oujda', 'field_of_study' => $field, 'study_level' => $level, 'bio' => $bio,
            ]);
            foreach ($offered as [$s, $l]) {
                $u[$key]->userSkills()->create(['skill_id' => $skills[$s]->id, 'type' => 'offered', 'level' => $l]);
            }
            foreach ($wanted as [$s, $l]) {
                $u[$key]->userSkills()->create(['skill_id' => $skills[$s]->id, 'type' => 'wanted', 'level' => $l]);
            }
        }

        // --- Demandes d'échange ---
        $exchange = function (string $from, string $to, string $offered, string $wanted, string $status, string $msg) use ($u, $skills) {
            $req = ExchangeRequest::create([
                'requester_id' => $u[$from]->id, 'receiver_id' => $u[$to]->id,
                'offered_skill_id' => $skills[$offered]->id, 'wanted_skill_id' => $skills[$wanted]->id,
                'message' => $msg, 'status' => $status,
            ]);

            UserNotification::send($u[$to]->id, 'request', $u[$from]->name . ' vous a envoyé une demande d\'échange.', '/exchanges/received');
            if ($status === 'accepted') {
                UserNotification::send($u[$from]->id, 'accepted', $u[$to]->name . ' a accepté votre demande d\'échange.', '/exchanges/accepted');
            } elseif ($status === 'declined') {
                UserNotification::send($u[$from]->id, 'declined', $u[$to]->name . ' a refusé votre demande d\'échange.', '/exchanges/sent');
            }

            return $req;
        };

        $r1 = $exchange('yassine', 'salma', 'PHP', 'Photoshop', 'accepted', 'Salut Salma ! Je t\'apprends PHP, tu m\'apprends Photoshop ?');
        $r2 = $exchange('omar', 'imane', 'Python', 'Cybersécurité', 'accepted', 'Bonjour, un échange Python contre Cybersécurité ?');
        $exchange('mehdi', 'yassine', 'Java', 'Laravel', 'pending', 'Je peux t\'aider en Java si tu m\'initie à Laravel.');
        $exchange('kenza', 'omar', 'Excel', 'Python', 'declined', 'Je te montre Excel avancé contre des bases de Python.');
        $exchange('anas', 'mehdi', 'Linux', 'Java', 'pending', 'Linux contre Java, ça te tente ?');
        $exchange('hiba', 'yassine', 'Figma', 'PHP', 'pending', 'Je peux te former sur Figma pour tes maquettes.');

        // --- Conversations de démonstration ---
        $talk = function (ExchangeRequest $req, array $lines) {
            $conv = Conversation::create([
                'exchange_request_id' => $req->id, 'user_one_id' => $req->requester_id, 'user_two_id' => $req->receiver_id,
            ]);
            foreach ($lines as $i => [$senderId, $body]) {
                $conv->messages()->create([
                    'sender_id' => $senderId, 'body' => $body, 'created_at' => now()->subMinutes(60 - $i * 7), 'updated_at' => now()->subMinutes(60 - $i * 7),
                ]);
            }
        };

        $talk($r1, [
            [$u['salma']->id, 'Avec plaisir Yassine ! On commence quand ?'],
            [$u['yassine']->id, 'Demain après les cours, en salle info ?'],
            [$u['salma']->id, 'Parfait, j\'apporte mon portable pour te montrer les calques.'],
            [$u['yassine']->id, 'Super, je prépare une intro à Laravel pour toi.'],
        ]);
        $talk($r2, [
            [$u['imane']->id, 'Hello Omar, d\'accord ! Je commence par les bases du pentest ?'],
            [$u['omar']->id, 'Oui, et je te prépare un script Python pour scanner des ports.'],
            [$u['imane']->id, 'Génial, merci !'],
        ]);

        UserNotification::send($u['salma']->id, 'message', 'Nouveau message de Yassine El Amrani.', '/messages/1');
        UserNotification::send($u['omar']->id, 'message', 'Nouveau message de Imane Chraibi.', '/messages/2');
    }
}
