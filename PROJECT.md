# Pembuatan Project Pengajuan TA

## Aksi CRUD

| Aksi | Kode | Deskripsi |
| :--- | :--- | :--- |
| **Create** | `C` | Pembuatan dan pengajuan judul TA oleh mahasiswa. |
| **Read** | `R` | Mahasiswa dan dosen membaca data dari database (status pengajuan judul TA, status dibaca, dan informasi terkait). |
| **Update** | `U` | Menampilkan perubahan status secara visual ke mahasiswa dan dosen. |
| **Delete** | `D` | Mahasiswa dapat menghapus pengajuan dalam 5 menit pertama sejak waktu pengajuan. |

## Flowchart Alur Mahasiswa

```mermaid
flowchart TB
    START["Mahasiswa membuka halaman pengajuan judul TA"] --> R["R: Membaca data pengajuan dari database"]
    R --> U["U: Menampilkan status pengajuan dan status dibaca terbaru"]
    U --> SUBMIT{"Melakukan pengajuan judul?"}

    SUBMIT -->|Ya| C["C: Mengisi judul dan mengirim pengajuan TA"]
    C --> SAVE["Menyimpan pengajuan dan waktu pengajuan ke database"]
    SAVE --> R

    SUBMIT -->|Tidak| DELETE{"Ingin menghapus pengajuan?"}
    DELETE -->|Tidak| FINISH(["SELESAI"])
    DELETE -->|Ya| TIME{"Masih dalam 5 menit pertama sejak pengajuan?"}
    TIME -->|Ya| D["D: Menghapus pengajuan dari database"]
    D --> R
    TIME -->|Tidak| BLOCK["Menampilkan pesan: batas waktu hapus sudah lewat"]
    BLOCK --> FINISH

    classDef process stroke:#818cf8,fill:#eef2ff
    classDef decision stroke:#fb923c,fill:#fff7ed
    classDef update stroke:#2dd4bf,fill:#f0fdfa
    classDef danger stroke:#f87171,fill:#fef2f2
    class START,R,C,BLOCK,FINISH process
    class SUBMIT,DELETE,TIME decision
    class SAVE,U update
    class D danger
```

## Flowchart Alur Dosen

```mermaid
flowchart TB
    START["Dosen membuka halaman pengajuan judul TA"] --> R["R: Membaca daftar pengajuan dari database"]
    R --> LIST["Menampilkan daftar dan status pengajuan"]
    LIST --> SELECT{"Membuka detail pengajuan?"}

    SELECT -->|Tidak| FINISH(["SELESAI"])
    SELECT -->|Ya| DETAIL["Dosen membaca detail pengajuan"]
    DETAIL --> READ["Menyimpan status sudah dibaca ke database"]
    READ --> CHANGE{"Mengubah status pengajuan?"}

    CHANGE -->|Ya| STATUS["Dosen memilih status pengajuan terbaru"]
    STATUS --> SAVE["Menyimpan perubahan status ke database"]
    SAVE --> U["U: Menampilkan status terbaru pada tampilan dosen dan mahasiswa"]
    CHANGE -->|Tidak| U

    U --> MORE{"Melihat pengajuan lain?"}
    MORE -->|Ya| R
    MORE -->|Tidak| FINISH

    classDef process stroke:#818cf8,fill:#eef2ff
    classDef decision stroke:#fb923c,fill:#fff7ed
    classDef update stroke:#2dd4bf,fill:#f0fdfa
    class START,R,LIST,DETAIL,STATUS,FINISH process
    class SELECT,CHANGE,MORE decision
    class READ,SAVE,U update
```

```