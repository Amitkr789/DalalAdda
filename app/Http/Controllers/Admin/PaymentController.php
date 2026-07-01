<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Models\Payment;

class PaymentController extends Controller
{
    // =========================
    // PAGE
    // =========================

    public function index()
    {
        $payments = Payment::latest()->get();

        return view(
            'admin.pages.payments',
            compact('payments')
        );
    }

    // =========================
    // STORE
    // =========================

    public function store(Request $request)
    {
        $qrCode = null;

        $contactImage = null;

        // QR CODE
        if($request->hasFile('qr_code')){

            $qrCode =
                time().'_qr.'.
                $request->qr_code
                ->extension();

            $request->qr_code->move(

                $_SERVER['DOCUMENT_ROOT'].'/uploads/payments',
                $qrCode
              
            );
        }

        // CONTACT IMAGE
        if($request->hasFile('contact_image')){

            $contactImage =
                time().'_contact.'.
                $request->contact_image
                ->extension();

            $request->contact_image->move(
                 $_SERVER['DOCUMENT_ROOT'].'/uploads/payments',
                $contactImage

            );
        }

        Payment::create([

            'qr_code' => $qrCode,

            'contact_image' => $contactImage,

            'note' => $request->note,

            'status' => $request->status

        ]);

        return response()->json([

            'status' => true

        ]);
    }

    // =========================
    // UPDATE
    // =========================

    public function update(Request $request,$id)
    {
        $payment = Payment::findOrFail($id);

        // QR UPDATE
        if($request->hasFile('qr_code')){

            if($payment->qr_code){

                $old =$_SERVER['DOCUMENT_ROOT'].'/uploads/payments'.$payment->qr_code;



                if(file_exists($old)){

                    unlink($old);

                }
            }

            $qrCode =
                time().'_qr.'.
                $request->qr_code
                ->extension();

            $request->qr_code->move(

               $_SERVER['DOCUMENT_ROOT'].'/uploads/payments',
                $qrCode

            );

            $payment->qr_code = $qrCode;
        }

        // CONTACT UPDATE
        if($request->hasFile('contact_image')){

            if($payment->contact_image){

                $old = $_SERVER['DOCUMENT_ROOT'].'/uploads/payments'.$payment->contact_image;


                if(file_exists($old)){

                    unlink($old);

                }
            }

            $contactImage =
                time().'_contact.'.
                $request->contact_image
                ->extension();

            $request->contact_image->move(
               
                 $_SERVER['DOCUMENT_ROOT'].'/uploads/payments',
                $contactImage

            );

            $payment->contact_image =
                $contactImage;
        }

        $payment->note =
            $request->note;

        $payment->status =
            $request->status;

        $payment->save();

        return response()->json([

            'status' => true

        ]);
    }

    // =========================
    // DELETE
    // =========================

    public function delete($id)
    {
        $payment = Payment::findOrFail($id);

        // DELETE QR
        if($payment->qr_code){

            $path =$_SERVER['DOCUMENT_ROOT'].'/uploads/payments'.$payment->qr_code;

            if(file_exists($path)){

                unlink($path);

            }
        }

        // DELETE CONTACT IMAGE
        if($payment->contact_image){

            $path =
                public_path(
                    $_SERVER['DOCUMENT_ROOT'].'/uploads/payments'.$payment->contact_image

                );

            if(file_exists($path)){

                unlink($path);

            }
        }

        $payment->delete();

        return response()->json([

            'status' => true

        ]);
    }
    // PaymentController.php

public function makePayment($amount)
{
    $payment = Payment::where(
        'status',
        1
    )->latest()->first();

    return view(
        'payment',
        compact(
            'payment',
            'amount'
        )
    );
}
}