<?php

namespace App\Http\Controllers;

use App\Http\Resources\NotesResource;
use App\Models\Notes;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

/**
 * @author Wiyan
 */

class NotesController extends Controller
{
    public function __construct()
    {
        
    }

    /**
     * Get All Data
     */
    public function index(Request $request)
    {
        $data = Notes::select('id', 'user_id', 'tanggal_buat', 'judul', 'catatan')
            ->with([
                'user:id,name'
            ])
            ->when(!empty($request['judul']), fn($q) => $q->where('judul', 'ilike', '%' . $request['judul'] . '%'))
            ->where('user_id', Auth::id())
            ->orderBy('tanggal_buat', 'desc')
            ->get();

        if ($data->count() === 0) {
            $result = [
                'response' => null,
                'metaData' => [
                    'message' => 'Data tidak ditemukan',
                    'code' => Response::HTTP_NOT_FOUND
                ]
            ];

            return response()->json($result, Response::HTTP_NOT_FOUND);
        } 

        $result = [
            'response' => [
                'notes' => NotesResource::collection($data)
            ],
            'metaData' => [
                'message' => 'Ok',
                'code' => Response::HTTP_OK
            ]
        ];

        return response()->json($result, Response::HTTP_OK);
    }

    /**
     * Show Data Note
     */
    public function show($id)
    {
        $data = Notes::select('id', 'user_id', 'tanggal_buat', 'judul', 'catatan')
            ->with([
                'user:id,name'
            ])
            ->where('id', $id)
            ->orderBy('tanggal_buat', 'desc')
            ->first();

        if (empty($data)) {
            $result = [
                'response' => null,
                'metaData' => [
                    'message' => 'Data tidak ditemukan',
                    'code' => Response::HTTP_NOT_FOUND
                ]
            ];

            return response()->json($result, Response::HTTP_NOT_FOUND);
        }

        $result = [
            'response' => [
                'note' => new NotesResource($data)
            ],
            'metaData' => [
                'message' => 'Ok',
                'code' => Response::HTTP_OK
            ]
        ];

        return response()->json($result, Response::HTTP_OK);
    }

    /**
     * Store New Data
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|max:50',
            'catatan' => 'required'
        ]);

        DB::beginTransaction();
        try {
            $newData = [
                'user_id' => Auth::id(),
                'tanggal_buat' => date('Y-m-d H:i'),
                'judul' => $request['judul'],
                'catatan' => $request['catatan']
            ];

            $note = Notes::create($newData);

            DB::commit();
            $result = [
                'response' => [
                    'id' => $note->id,
                    'judul' => $note->judul
                ],
                'metaData' => [
                    'message' => 'Ok',
                    'code' => Response::HTTP_CREATED
                ]
            ];

            return response()->json($result, Response::HTTP_CREATED);
        } catch (Exception $e) {
            DB::rollBack();
            $result = [
                'response' => null,
                'metaData' => [
                    'message' => 'Gagal',
                    'code' => Response::HTTP_BAD_REQUEST
                ]
            ];

            return response()->json($result, Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Update Data
     */
    public function update($id, Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|max:50',
            'catatan' => 'required'
        ]);

        DB::beginTransaction();
        try {
            $update = [
                'judul' => $validated['judul'],
                'catatan' => $validated['catatan']
            ];

            $note = Notes::findOrFail($id)->update($update);

            DB::commit();
            $result = [
                'response' => [
                    'id' => $id
                ],
                'metaData' => [
                    'message' => 'Ok',
                    'code' => Response::HTTP_CREATED
                ]
            ];

            return response()->json($result, Response::HTTP_CREATED);
        } catch (Exception $e) {
            DB::rollBack();
            $result = [
                'response' => null,
                'metaData' => [
                    'message' => 'Gagal',
                    'core' => Response::HTTP_BAD_REQUEST
                ]
            ];

            return response()->json($result, Response::HTTP_BAD_REQUEST);
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $delete = Notes::findOrFail($id)->delete();

            DB::commit();
            $result = [
                'response' => [
                    'id' => $id
                ],
                'metaData' => [
                    'message' => 'Ok',
                    'code' => Response::HTTP_CREATED
                ]
            ];

            return response()->json($result, Response::HTTP_CREATED);
        } catch (Exception $e) {
            DB::rollBack();
            $result = [
                'response' => null,
                'metaData' => [
                    'message' => 'Gagal',
                    'core' => Response::HTTP_BAD_REQUEST
                ]
            ];

            return response()->json($result, Response::HTTP_BAD_REQUEST);
        }
    }
}
