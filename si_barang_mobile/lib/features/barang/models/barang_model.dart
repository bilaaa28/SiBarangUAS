import '../../kategori/models/kategori_model.dart';

class Barang {
  final int id;
  final String kodeBarang;
  final String namaBarang;
  final int hargaBeli;
  final int hargaJual;
  final int kategoriId;
  final String satuan;
  final String? deskripsi;
  final int stok;
  final bool stokRendah;
  final Kategori? kategori;

  Barang({
    required this.id,
    required this.kodeBarang,
    required this.namaBarang,
    required this.hargaBeli,
    required this.hargaJual,
    required this.kategoriId,
    required this.satuan,
    this.deskripsi,
    required this.stok,
    required this.stokRendah,
    this.kategori,
  });

  factory Barang.fromJson(Map<String, dynamic> json) {
    return Barang(
      id: json['id'],
      kodeBarang: json['kode_barang'],
      namaBarang: json['nama_barang'],
      hargaBeli: int.parse(json['harga_beli'].toString()),
      hargaJual: int.parse(json['harga_jual'].toString()),
      kategoriId: json['kategori_id'],
      satuan: json['satuan'],
      deskripsi: json['deskripsi'],
      stok: json['stok'],
      stokRendah: json['stok_rendah'] ?? false,
      kategori: json['kategori'] != null ? Kategori.fromJson(json['kategori']) : null,
    );
  }
}
