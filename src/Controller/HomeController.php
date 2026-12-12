<?php

namespace Watson\Controller;

use Silex\Application;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class HomeController {

    /**
     * Home page controller.
     *
     * @param Application $app Silex application
     */
    public function indexAction($page, Application $app) {
		$count = $app['dao.link']->countAll();
		$pageCount = (int) max(1, ceil($count / 15));
		$basePath = '/';
		if ($page < 1 || $page > $pageCount) {
			return $app['twig']->render('error.html.twig', array(
				'message' => 'This page does not exist.',
			));
		}
		$links = $app['dao.link']->findPage($page);
        return $app['twig']->render('index.html.twig', array(
			'links' => $links,
			'page' => (int) $page,
			'pageCount' => $pageCount,
			'basePath' => $basePath,
		));
    }

    /**
     * RSS controller.
     *
     * @param Application $app Silex application
     */
    public function rssAction(Application $app) {
        $links = $app['dao.link']->findLastLinks(15);
        $xml   = $app['twig']->render('rss.xml.twig', array('links' => $links));

        return new Response($xml, 200, array(
            'Content-Type' => 'application/xml; charset=utf-8'
        ));
    }

    /**
     * Link details controller.
     *
     * @param integer $id Link id
     * @param Request $request Incoming request
     * @param Application $app Silex application
     */
    public function linkAction($id, Request $request, Application $app) {
        $link = $app['dao.link']->find($id);
        if ($app['security.authorization_checker']->isGranted('IS_AUTHENTICATED_FULLY')) {
            // A user is fully authenticated : he can add comments
            // Check if he's author for manage link

        }
        return $app['twig']->render('link.html.twig', array(
            'link' => $link
        ));
    }

    /**
     * Links by tag controller.
     *
     * @param integer $id Tag id
     * @param Request $request Incoming request
     * @param Application $app Silex application
     */
    public function tagAction($id, $page, Request $request, Application $app) {
        $tag   = $app['dao.tag']->findTagName($id);
		$count = $app['dao.link']->countAllTagged($id);
		$pageCount = (int) max(1, ceil($count / 15));
		$basePath = '/tag/'.$id.'/';
		if ($page < 1 || $page > $pageCount) {
			return $app['twig']->render('error.html.twig', array(
				'message' => 'This page does not exist.',
			));
		}
		$links = $app['dao.link']->findPageByTag($id, $page);
        return $app['twig']->render('result_tag.html.twig', array(
            'links' => $links,
            'tag'   => $tag,
			'page' => (int) $page,
			'pageCount' => $pageCount,
			'basePath' => $basePath,
        ));
    }

    /**
     * User login controller.
     *
     * @param Request $request Incoming request
     * @param Application $app Silex application
     */
    public function loginAction(Request $request, Application $app) {
        return $app['twig']->render('login.html.twig', array(
            'error'         => $app['security.last_error']($request),
            'last_username' => $app['session']->get('_security.last_username'),
            )
        );
    }
}
