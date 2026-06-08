<?php
namespace App\Middleware;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Cake\Http\Response;

class ContextFilterMiddleware implements MiddlewareInterface
{
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $session = $request->getAttribute('session');
        $params = $request->getAttribute('params');
        $identity = $request->getAttribute('identity');

        // 1. Toujours laisser passer les pages de connexion/déconnexion et sélection
        $allowedActions = ['login', 'logout', 'selectContext'];
        if (in_array($params['action'], $allowedActions) || $params['controller'] === 'Pages') {
            return $handler->handle($request);
        }

        if ($identity) {
            // 2. Laisser passer le Super Admin
            if ($identity->get('role') === 'super_admin') {
                return $handler->handle($request);
            }

            // 3. LA CORRECTION :
            // On vérifie qu'on a AU MOINS une entreprise en session.
            // Si l'utilisateur est un admin d'entreprise, agency_id sera null mais company_id sera là.
            $hasCompany = $session->read('Config.company_id');
            
            if (!$hasCompany) {
                $response = new \Cake\Http\Response();
                return $response->withLocation('/users/select-context')
                                ->withStatus(302);
            }
        }

        return $handler->handle($request);
    }
}