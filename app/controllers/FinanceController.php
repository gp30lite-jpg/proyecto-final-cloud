<?php
declare(strict_types=1);

final class FinanceController
{
    public function __construct(private PDO $db) {}

    public function payments(): void
    {
        $user = require_role(['Administrador', 'Cliente']);
        $paymentMethods = (new Operations($this->db))->paymentMethods();
        $paymentReview = new PaymentReview($this->db);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $id = filter_var($_POST['cita'] ?? '', FILTER_VALIDATE_INT);
            $amount = filter_var($_POST['monto'] ?? '', FILTER_VALIDATE_FLOAT);
            $method = $_POST['metodo'] ?? '';
            if (!$id || $amount === false || $amount <= 0 || !is_string($method)
                || !in_array($method, $paymentMethods, true)) {
                flash('error', 'Revisa los datos del pago.');
                redirect('payments');
            }
            $appointments = $paymentReview->payableAppointments(
                $user['role'] === 'Administrador' ? null : $user['id'],
                $id
            );
            $appointment = $appointments[0] ?? null;
            if (!$appointment) {
                flash('error', 'La cita no está disponible para registrar un pago o ya tiene uno.');
                redirect('payments');
            }
            if (abs((float) $appointment['monto_pendiente'] - (float) $amount) > 0.009) {
                flash('error', 'El monto debe coincidir con el precio final de la cita, después de descuentos.');
                redirect('payments');
            }
            try {
                $paymentReview->createPayment([
                    'cita' => $id, 'monto' => $amount, 'metodo' => $method, 'estado' => 'Completado',
                ]);
            } catch (DomainException $exception) {
                flash('error', $exception->getMessage());
                redirect('payments');
            }
            flash('success', 'El pago se registró correctamente.');
            redirect('payments');
        }
        $payable = $paymentReview->payableAppointments(
            $user['role'] === 'Administrador' ? null : $user['id']
        );
        render('finance/payments', [
            'title' => 'Pagos',
            'payments' => $paymentReview->payments($user['role'] === 'Administrador' ? null : $user['id']),
            'payable' => $payable,
            'paymentMethods' => $paymentMethods,
            'isAdmin' => $user['role'] === 'Administrador',
        ]);
    }

    public function reviews(): void
    {
        $user = require_role(['Administrador', 'Cliente']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $id = filter_var($_POST['cita'] ?? '', FILTER_VALIDATE_INT);
            $rating = filter_var($_POST['calificacion'] ?? '', FILTER_VALIDATE_INT);
            $comment = trim($_POST['comentario'] ?? '');
            if (!$id || !$rating || $rating < 1 || $rating > 5 || mb_strlen($comment) > 2000) {
                flash('error', 'Selecciona una calificación entre 1 y 5; el comentario permite hasta 2000 caracteres.');
                redirect('reviews');
            }
            $paymentReview = new PaymentReview($this->db);
            if (!$paymentReview->isReviewable(
                $id,
                $user['role'] === 'Administrador' ? null : $user['id']
            )) {
                flash('error', 'Solo se puede reseñar una cita completada y todavía no reseñada.');
                redirect('reviews');
            }
            try {
                $paymentReview->createReview([
                    'cita' => $id, 'calificacion' => $rating, 'comentario' => $comment,
                ]);
            } catch (DomainException $exception) {
                flash('error', $exception->getMessage());
                redirect('reviews');
            }
            flash('success', 'Gracias. Tu reseña quedó registrada.');
            redirect('reviews');
        }
        $paymentReview = new PaymentReview($this->db);
        $reviewable = $paymentReview->reviewableAppointments(
            $user['role'] === 'Administrador' ? null : $user['id']
        );
        render('finance/reviews', [
            'title' => 'Reseñas',
            'reviews' => $paymentReview->reviews($user['role'] === 'Administrador' ? null : $user['id']),
            'reviewable' => $reviewable,
            'isAdmin' => $user['role'] === 'Administrador',
        ]);
    }
}
