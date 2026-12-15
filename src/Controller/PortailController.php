<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\Routing\Attribute\Route;

final class PortailController extends AbstractController
{
    private function getCheminCsv(): string
    {
        return $this->getParameter('kernel.project_dir') . '/var/visiteurs_cv.csv';
    }

    #[Route('/', name: 'app_accueil')]
    public function accueil(): Response
    {
        return $this->render('portail/accueil.html.twig', [
            'title' => 'Accueil — Maël Buffin',
        ]);
    }

    #[Route('/loisirs', name: 'app_loisirs')]
    public function loisirs(): Response
    {
        return $this->render('portail/loisirs.html.twig', [
            'title' => 'Loisirs & Projets — Maël Buffin',
        ]);
    }

    #[Route('/presentation', name: 'app_presentation', methods: ['GET', 'POST'])]
    public function presentation(Request $request): Response
    {
        $session = $request->getSession();
        $accesCv = false;
        $erreurFormulaire = null;
        $erreurAdmin = null;
        $visiteur = [
            'nom' => '',
            'entreprise' => '',
            'email' => '',
        ];

        $codeAdminAttendu = $_ENV['ADMIN_SECRET_CODE'] ?? 'MonCodeSecret2026';

        if ($request->isMethod('POST')) {
            $action = (string) $request->request->get('action', 'cv');

            if ($action === 'admin_login') {
                $codeSaisi = trim((string) $request->request->get('admin_code', ''));
                if ($codeSaisi !== '' && hash_equals($codeAdminAttendu, $codeSaisi)) {
                    $session->set('is_admin', true);
                } else {
                    $erreurAdmin = 'Code administrateur incorrect.';
                }
            } elseif ($action === 'admin_logout') {
                $session->remove('is_admin');
            } else {
                $visiteur['nom'] = trim((string) $request->request->get('nom', ''));
                $visiteur['entreprise'] = trim((string) $request->request->get('entreprise', ''));
                $visiteur['email'] = trim((string) $request->request->get('email', ''));
                $consentement = $request->request->get('consentement');

                if ($visiteur['nom'] === '' || $visiteur['email'] === '' || !filter_var($visiteur['email'], FILTER_VALIDATE_EMAIL)) {
                    $erreurFormulaire = 'Veuillez renseigner votre nom et une adresse e-mail valide pour débloquer le téléchargement du CV.';
                } elseif (!$consentement) {
                    $erreurFormulaire = 'Veuillez cocher la case de consentement avant de valider.';
                } else {
                    $accesCv = true;
                    $this->enregistrerVisiteurCsv($visiteur, $request);
                }
            }
        }

        $isAdmin = (bool) $session->get('is_admin', false);
        $logsVisiteurs = $isAdmin ? $this->lireVisiteursCsv() : [];

        return $this->render('portail/presentation.html.twig', [
            'title' => 'CV — Maël Buffin',
            'acces_cv' => $accesCv,
            'erreur_formulaire' => $erreurFormulaire,
            'erreur_admin' => $erreurAdmin,
            'visiteur' => $visiteur,
            'is_admin' => $isAdmin,
            'logs_visiteurs' => $logsVisiteurs,
        ]);
    }

    #[Route('/cv/telecharger', name: 'app_cv_download', methods: ['GET'])]
    public function telechargerCv(): Response
    {
        $cheminFichier = $this->getParameter('kernel.project_dir') . '/public/docs/CV_Mael_Buffin.pdf';

        if (!file_exists($cheminFichier)) {
            throw $this->createNotFoundException('Le fichier CV_Mael_Buffin.pdf est introuvable dans public/docs/.');
        }

        $response = new BinaryFileResponse($cheminFichier);
        $response->setContentDisposition(
            ResponseHeaderBag::DISPOSITION_ATTACHMENT,
            'CV_Mael_Buffin.pdf'
        );

        return $response;
    }

    #[Route('/admin/export-csv', name: 'app_admin_export_csv', methods: ['GET'])]
    public function exportCsv(Request $request): Response
    {
        if (!$request->getSession()->get('is_admin', false)) {
            throw $this->createAccessDeniedException('Accès réservé à l’administrateur.');
        }

        $cheminCsv = $this->getCheminCsv();
        if (!file_exists($cheminCsv)) {
            file_put_contents($cheminCsv, "\xEF\xBB\xBFDate;Heure;Nom;Entreprise;Email;IP\n");
        }

        $response = new BinaryFileResponse($cheminCsv);
        $response->setContentDisposition(
            ResponseHeaderBag::DISPOSITION_ATTACHMENT,
            'visiteurs_cv_' . date('Y-m-d') . '.csv'
        );

        return $response;
    }

    #[Route('/portfolio', name: 'app_portfolio')]
    public function portfolio(): Response
    {
        return $this->render('portail/portfolio.html.twig', [
            'title' => 'E-Portfolio — Maël Buffin',
        ]);
    }

    private function enregistrerVisiteurCsv(array $visiteur, Request $request): void
    {
        $cheminCsv = $this->getCheminCsv();
        $nouveauFichier = !file_exists($cheminCsv);

        $handle = fopen($cheminCsv, 'ab');
        if ($handle === false) {
            return;
        }

        if ($nouveauFichier) {
            // BOM UTF-8 pour qu'Excel affiche les accents correctement
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Date', 'Heure', 'Nom', 'Entreprise', 'Email', 'IP'], ';');
        }

        $maintenant = new \DateTimeImmutable('now', new \DateTimeZone('Europe/Paris'));
        fputcsv($handle, [
            $maintenant->format('d/m/Y'),
            $maintenant->format('H:i:s'),
            $visiteur['nom'],
            $visiteur['entreprise'] !== '' ? $visiteur['entreprise'] : 'Non renseigné',
            $visiteur['email'],
            $request->getClientIp() ?? 'Inconnue',
        ], ';');

        fclose($handle);
    }

    private function lireVisiteursCsv(): array
    {
        $cheminCsv = $this->getCheminCsv();
        if (!file_exists($cheminCsv)) {
            return [];
        }

        $lignes = [];
        $handle = fopen($cheminCsv, 'rb');
        if ($handle === false) {
            return [];
        }

        // Ignorer le BOM UTF-8 éventuel
        $bom = fread($handle, 3);
        if ($bom !== "\xEF\xBB\xBF") {
            rewind($handle);
        }

        $entete = fgetcsv($handle, 0, ';');
        while (($data = fgetcsv($handle, 0, ';')) !== false) {
            if (count($data) >= 5) {
                $lignes[] = [
                    'date' => $data[0] ?? '',
                    'heure' => $data[1] ?? '',
                    'nom' => $data[2] ?? '',
                    'entreprise' => $data[3] ?? '',
                    'email' => $data[4] ?? '',
                    'ip' => $data[5] ?? '',
                ];
            }
        }
        fclose($handle);

        return array_reverse($lignes);
    }
}