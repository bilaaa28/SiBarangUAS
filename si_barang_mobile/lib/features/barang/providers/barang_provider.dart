import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../core/network/api_client.dart';
import '../../../core/constants/api_constants.dart';
import '../models/barang_model.dart';

class BarangNotifier extends AsyncNotifier<List<Barang>> {
  @override
  Future<List<Barang>> build() async {
    return _fetchData();
  }

  Future<List<Barang>> _fetchData({String? search, int? kategoriId, bool stokRendah = false}) async {
    final queryParams = <String, dynamic>{};
    if (search != null && search.isNotEmpty) queryParams['search'] = search;
    if (kategoriId != null) queryParams['kategori_id'] = kategoriId;
    if (stokRendah) queryParams['stok_rendah'] = 'true';

    final response = await ApiClient.instance.get(
      ApiConstants.barang,
      queryParameters: queryParams,
    );
    
    final rawData = response.data['data'];
    final List list = (rawData is List) ? rawData : rawData['data'];
    return list.map((e) => Barang.fromJson(e)).toList();
  }

  Future<void> fetchBarang({String? search, int? kategoriId, bool stokRendah = false}) async {
    state = const AsyncValue.loading();
    try {
      final barangs = await _fetchData(search: search, kategoriId: kategoriId, stokRendah: stokRendah);
      state = AsyncValue.data(barangs);
    } catch (e, stack) {
      state = AsyncValue.error(e, stack);
    }
  }

  Future<bool> deleteBarang(int id) async {
    try {
      await ApiClient.instance.delete('${ApiConstants.barang}/$id');
      fetchBarang();
      return true;
    } catch (e) {
      return false;
    }
  }
}

final barangProvider = AsyncNotifierProvider<BarangNotifier, List<Barang>>(() {
  return BarangNotifier();
});
