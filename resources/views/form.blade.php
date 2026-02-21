
        <div class="mt-3">
            <label for="completedName">
                completedName
            </label>
            <input type="text" value="{{old('completedName', $stagiaire->completedName ?? '')}}" name="completedName" id="" class="form-control @error('completedName') is-invalid @enderror">
            @error('completedName')
                <p class="text-danger"> {{$message}} </p>
            @enderror
        </div>
        <div class="mt-3">
            <label for="gender">
                gender
            </label>
            <input type="text" value="{{old('gender', $stagiaire->gender ?? '')}}" name="gender" id="" class="form-control @error('gender') is-invalid @enderror ">
            @error('gender')
                <p class="text-danger">{{$message}}</p>
            @enderror
        </div>
        <div class="mt-3">
            <label for="dateNaissance">
                dateNaissance
            </label>
            <input type="date" value="{{old('dateNaissance', $stagiaire->dateNaissance ?? '')}}" name="dateNaissance" id="" class="form-control @error('dateNaissance') is-invalid @enderror">
            @error('dateNaissance')
                <p class="text-danger">{{$message}}</p>
            @enderror
        </div>
        <div class="mt-3">
            <label for="note">
                note
            </label>
            <input type="text" value="{{old('note', $stagiaire->note ?? '')}}" name="note" id="" class="form-control @error('note') is-invalid @enderror">
            @error('note')
                <p class="text-danger">{{$message}}</p>
            @enderror
        </div>
        <div class="mt-3">
            <label for="groupe">
                groupe
            </label>
            <input type="text" value="{{old('groupe', $stagiaire->groupe ?? '')}}" name="groupe" id="" class="form-control @error('groupe') is-invalid @enderror">
            @error('groupe')
                <p class="text-danger">{{$message}}</p>
            @enderror
        </div>
        <button type="submit" class="btn btn-success mt-3">Enregistrer</button>