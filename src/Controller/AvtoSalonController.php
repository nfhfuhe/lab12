<?php

namespace App\Controller;
use App\Entity\Users;
use App\Repository\UsersRepository;
use App\Entity\Orders;
use App\Repository\CarsRepository;
use App\Repository\OrdersRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AvtoSalonController extends AbstractController
{
    #[Route('/avtoSalon/users', name: 'users')]
    public function UsersViewer(UsersRepository $usersRepository): Response
    {
        $users = $usersRepository->createQueryBuilder('u')
            ->select('u.Name', 'COUNT(o.id) as orderCount')
            ->Join('u.orders', 'o')
            ->groupBy('u.id')
            ->getQuery()
            ->getResult();
        return $this->render('avto_salon/users.html.twig',
         [ "users" => $users]);
    }
    #[Route('avtoSalon/orders', name: 'orders')]
    public function OrdersViwer(OrdersRepository $ordersRepository): Response
    {
    $orders = $ordersRepository->createQueryBuilder('o')
        ->select('u.Name as userName', 'o.id as orderId', 'SUM(c.Price) as orderPrice')
        ->join('o.UserId', 'u') 
        ->join('o.Cars', 'c') 
        ->groupBy('o.id')    
        ->getQuery()
        ->getResult();

    return $this->render('avto_salon/orders.html.twig',
    [
        'orders' => $orders,
    ]);
    }
    #[Route('avtoSalon/Favorits', name: 'favorits')]
    public function FavoritsViwer(UsersRepository $usersRepository): Response
    {
        $topUsers = $usersRepository->createQueryBuilder('u')
            ->select('u.Name as userName', 'SUM(c.Price) as totalSpent')
            ->join('u.orders', 'o') 
            ->join('o.Cars', 'c') 
            ->groupBy('u.id')
            ->orderBy('totalSpent' , 'DESC')
            ->setMaxResults(3)
            ->getQuery()
            ->getResult();

        return $this->render('avto_salon/favorits.html.twig',
        [
            'topUsers' => $topUsers,
        ]);
    }
    #[Route('avtoSalon/AVG', name : 'AVG')]
    public function avgVirwer(OrdersRepository $ordersRepository): Response
    {
        $sum = $ordersRepository->createQueryBuilder('o')
        ->select('SUM(c.Price)')
        ->join('o.Cars','c')
        ->getQuery()
        ->getSingleScalarResult();
        $count = $ordersRepository->createQueryBuilder('o')
        ->select('COUNT(o.id)')
        ->getQuery()
        ->getSingleScalarResult();
        $AVGprice = $sum / $count;
        return $this->render('avto_salon/AVG.html.twig',
        [
            'AVGprice' => $AVGprice
        ]);
    }
    #[Route('avtoSalon/bestCar', name: 'bestCar')]
    public function bestCarViwer(CarsRepository $carsRepository) : Response{
        $bestCar = $carsRepository->createQueryBuilder('c')
        ->select('c.Name', 'c.Price')
        ->orderBy('c.Price', 'DESC')
        ->setMaxResults(1)
        ->getQuery()
        ->getSingleResult();
        return $this->render('avto_salon/bestCar.html.twig',
        [
            'bestCar' => $bestCar
        ]);
    }
}

