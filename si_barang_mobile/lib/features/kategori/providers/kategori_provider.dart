import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../core/network/api_client.dart';
import '../../../core/constants/api_constants.dart';
import '../models/kategori_model.dart';

class KategoriNotifier extends AsyncNotifier<List<Kategori>> {
  @override
  Future<List<Kategori>> build() async {
    return _fetchData();
  }

  Future<List<Kategori>> _fetchData() async {
    final response = await ApiClient.instance.get(ApiConstants.kategori);
    final rawData = response.data['data'];
    final List list = (rawData is List) ? rawData : rawData['data'];
    return list.map((e) => Kategori.fromJson(e)).toList();
  }

  Future<bool> addKategori(String nama, String? deskripsi) async {
    try {
      await ApiClient.instance.post(
        ApiConstants.kategori,
        data: {
          'nama_kategori': nama,
          'deskripsi': deskripsi,
        },
      );
      ref.invalidateSelf();
      return true;
    } catch (e) {
      return false;
    }
  }

  Future<bool> updateKategori(int id, String nama, String? deskripsi) async {
    try {
      await ApiClient.instance.put(
        '${ApiConstants.kategori}/$id',
        data: {
          'nama_kategori': nama,
          'deskripsi': deskripsi,
        },
      );
      ref.invalidateSelf();
      return true;
    } catch (e) {
      return false;
    }
  }

  Future<bool> deleteKategori(int id) async {
    try {
      await ApiClient.instance.delete('${ApiConstants.kategori}/$id');
      ref.invalidateSelf();
      return true;
    } catch (e) {
      return false;
    }
  }
}

final kategoriProvider = AsyncNotifierProvider<KategoriNotifier, List<Kategori>>(() {
  return KategoriNotifier();
});
