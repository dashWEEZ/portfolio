<?php

namespace App\Controller;

use App\Entity\VisiteurCv;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\Routing\Attribute\Route;

final class PortailController extends AbstractController
{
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
    public function presentation(Request $request, EntityManagerInterface $entityManager): Response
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

        $codeAdminAttendu = $_ENV['ADMIN_SECRET_CODE'] ?? $_SERVER['ADMIN_SECRET_CODE'] ?? 'MonCodeSecret2026';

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
                    try {
                        $entree = new VisiteurCv(
                            $visiteur['nom'],
                            $visiteur['entreprise'],
                            $visiteur['email'],
                            $this->recupererIpVisiteur($request)
                        );
                        $entityManager->persist($entree);
                        $entityManager->flush();
                    } catch (\Throwable) {
                        // Base indisponible en local : on débloque quand même le CV sans faire planter la page
                    }
                }
            }
        }

        $isAdmin = (bool) $session->get('is_admin', false);
        $logsVisiteurs = [];
        if ($isAdmin) {
            try {
                $logsVisiteurs = $this->lireVisiteursBdd($entityManager);
            } catch (\Throwable) {
                $logsVisiteurs = [];
            }
        }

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
    public function exportCsv(Request $request, EntityManagerInterface $entityManager): Response
    {
        if (!$request->getSession()->get('is_admin', false)) {
            throw $this->createAccessDeniedException('Accès réservé à l’administrateur.');
        }

        $visiteurs = $entityManager->getRepository(VisiteurCv::class)
            ->findBy([], ['dateEnregistrement' => 'DESC']);

        $response = new StreamedResponse(function () use ($visiteurs) {
            $handle = fopen('php://output', 'wb');
            if ($handle === false) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Date', 'Heure', 'Nom', 'Entreprise', 'Email', 'IP'], ';', '"', '\\');

            foreach ($visiteurs as $v) {
                fputcsv($handle, [
                    $v->getDateEnregistrement()->format('d/m/Y'),
                    $v->getDateEnregistrement()->format('H:i:s'),
                    $v->getNom(),
                    $v->getEntreprise(),
                    $v->getEmail(),
                    $v->getIp(),
                ], ';', '"', '\\');
            }

            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv; charset=utf-8');
        $response->headers->set(
            'Content-Disposition',
            $response->headers->makeDisposition(
                ResponseHeaderBag::DISPOSITION_ATTACHMENT,
                'visiteurs_cv_' . date('Y-m-d') . '.csv'
            )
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

    private function recupererIpVisiteur(Request $request): string
    {
        $forwardedFor = $request->headers->get('X-Forwarded-For');
        if ($forwardedFor) {
            $ips = array_map('trim', explode(',', $forwardedFor));
            if (!empty($ips[0])) {
                return $ips[0];
            }
        }

        return $request->getClientIp() ?? 'Inconnue';
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function lireVisiteursBdd(EntityManagerInterface $entityManager): array
    {
        $visiteurs = $entityManager->getRepository(VisiteurCv::class)
            ->findBy([], ['dateEnregistrement' => 'DESC']);

        $lignes = [];
        foreach ($visiteurs as $v) {
            $lignes[] = [
                'date' => $v->getDateEnregistrement()->format('d/m/Y'),
                'heure' => $v->getDateEnregistrement()->format('H:i:s'),
                'nom' => $v->getNom(),
                'entreprise' => $v->getEntreprise(),
                'email' => $v->getEmail(),
                'ip' => $v->getIp(),
            ];
        }

        return $lignes;
    }
}